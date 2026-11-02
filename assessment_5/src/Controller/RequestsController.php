<?php
declare(strict_types=1);

namespace App\Controller;

/**
 * Requests Controller
 *
 * @property \App\Model\Table\RequestsTable $Requests
 */
class RequestsController extends AppController
{
    /**
     * Return current caseworker user identity.
     *
     */
    protected function currentCaseworker(): \App\Model\Entity\User
    {
        $identity = $this->Authentication->getIdentity();
        // Check user has logged in first b4 continuing.
        if (!$identity) {
            throw new \Cake\Http\Exception\ForbiddenException(__('Please log in.'));
        }
        $user = $identity->getOriginalData();
        // Check user role is caseworker and has active account.
        if ($user->role !== 'Caseworker' || $user->account_status !== 'Active'){
            throw new \Cake\Http\Exception\ForbiddenException(__('Caseworker access only.'));
        }

        return $this->fetchTable('Users')->get(
            $user->user_id,
            contain: ['PartnerAgency']
        );
    }

    /**
     * Index method
     * To be used by Caseworker
     * View list of requests made by the logged in caseworker
     * Does not show all requests, only requests made by caseworker
     *
     */
    public function index($requestId = null)
    {
        $caseworker = $this->currentCaseworker();
        $this->viewBuilder()->setLayout('caseworker');

        if ($requestId === null) {
            $query = $this->fetchTable('Requests')->find()
                ->where(['Requests.caseworker_id' => $caseworker->user_id])
                ->contain(['RequestItems'])
                ->orderBy(['Requests.request_id' => 'DESC']);
            $requests = $this->paginate($query);

            $this->set(compact('requests'));
            return;
        }

        $request = $this->fetchTable('Requests')->find()
            ->where([
                'Requests.request_id' => $requestId,
                'Requests.caseworker_id' => $caseworker->user_id,
            ])
            ->contain(['PartnerAgencies', 'RequestItems' => ['Items']])
            ->firstOrFail();

        $this->set(compact('request'));
        $this->render('detail');
    }

    /**
     * View method
     * Details of request with list of request items.
     *
     */
    public function view($id = null)
    {
        $caseworker = $this->currentCaseworker();
        $this->viewBuilder()->setLayout('caseworker');

        // Query to get details for specific request id.
        $request = $this->fetchTable('Requests')->find()
            ->where([
                'Requests.request_id' => $id,
            ])
            ->contain([
                'PartnerAgencies',
                // List of every item in this request with details.
                'RequestItems' => [
                    'Items',
                    'sort' => ['RequestItems.request_item_id' => 'ASC'],
                ],
            ])
            ->firstOrFail();

        $this->set(compact('request'));
    }

    /**
     * Add method
     * Add request to table when form is submitted.
     * Set request status to submitted.
     *
     */
    public function add()
    {
        $this->viewBuilder()->setLayout('caseworker');
        $caseworker = $this->currentCaseworker();
        $agency = $caseworker->partner_agency;

        if (!$agency) {
            $this->Flash->error(__('Your account is not linked to a partner agency.'));
            return $this->redirect(['controller' => 'Users', 'action' => 'caseworkerDashboard']);
        }

        // Fetch cart items to display in submission form.
        $cartItems = $this->fetchTable('CartItems')->find()
            ->where(['CartItems.user_id' => $caseworker->user_id])
            ->contain(['Items'])
            ->all()
            ->toArray();

        $request = $this->Requests->newEmptyEntity();

        if ($this->request->is('post')) {
            $data = $this->request->getData();
            unset(
                $data['caseworker_id'],
                $data['partner_agency_id'],
                $data['status'],
                $data['action']
            );

            // only these fields are asked for in the form
            $request = $this->Requests->patchEntity($request, $data, [
                'fields' => [
                    'client_household_suburb',
                    'priority',
                    'relevant_circumstances',
                    'transport_constraints',
                ],
            ]);

            // set caseworker id and agency from session, not form.
            $request->caseworker_id = $caseworker->user_id;
            $request->partner_agency_id = $agency->partner_agency_id;

            // can't create request if cart is empty
            if (empty($cartItems)) {
                $this->Flash->error(__('Your cart is empty.'));
                return $this->redirect(['controller' => 'CartItems', 'action' => 'view']);
            }

            // check every cart item is still available and eligible
            $problems = [];
            $validItems = [];

            foreach ($cartItems as $row) {
                $item = $row->item;

                if (!$item) {
                    $problems[] = __('Item #{0} no longer exists.', $row->item_id);
                    continue;
                }
                if ($item->status !== 'Available') {
                    $problems[] = __('"{0}" is no longer available (status: {1}).',
                        $item->item_type, $item->status);
                    continue;
                }
                if (!in_array($item->category, ['Furniture', 'Appliance'], true)) {
                    $problems[] = __('"{0}" is not in an eligible category.', $item->item_type);
                    continue;
                }

                $validItems[] = $item;
            }

            // any problem sends the caseworker back to the cart
            if ($problems) {
                foreach ($problems as $problem) {
                    $this->Flash->error($problem);
                }
                return $this->redirect(['controller' => 'CartItems', 'action' => 'view']);
            }

            // re-render the form if validation failed
            if ($request->getErrors()) {
                $this->set(compact('request', 'caseworker', 'agency', 'cartItems'));
                return;
            }

            $request->status = 'Submitted';
            $request->submitted_at = new \Cake\I18n\FrozenTime();

            // save the request
            $saved = $this->Requests->getConnection()->transactional(function () use (
                $request, $validItems, $caseworker
            ) {
                if (!$this->Requests->save($request)) {
                    $this->Flash->error(__('Save failed: {0}',
                        json_encode($request->getErrors()) ?: 'no validation errors, likely a database constraint'));
                    return false;
                }

                // create new request items
                $requestItems = $this->fetchTable('RequestItems');
                foreach ($validItems as $item) {
                    $line = $requestItems->newEmptyEntity();
                    $line->request_id = $request->request_id;
                    $line->item_id = $item->item_id;
                    $line->status = 'Pending';
                    if (!$requestItems->save($line)) {
                        return false;
                    }
                }

                // remove cart items associated with caseworker
                $this->fetchTable('CartItems')->deleteAll([
                    'user_id' => $caseworker->user_id,
                ]);

                return true;
            });

            if ($saved) {
                $this->Flash->success(__('Request submitted.'));
                return $this->redirect([
                    'controller' => 'Users',
                    'action' => 'caseworkerDashboard',
                ]);
            }

            $this->Flash->error(__('The request could not be saved. Please try again.'));
        }

        $this->set(compact('request', 'caseworker', 'agency', 'cartItems'));
    }

    /**
     * Edit method
     *
     * @param string|null $id Request id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit(int $id)
    {
        $caseworker = $this->currentCaseworker();

        $request = $this->Requests->get($id, contain: ['RequestItems']);

        if ($request->caseworker_id !== $caseworker->user_id) {
            throw new ForbiddenException(__('You can only edit your own requests.'));
        }

        if (!in_array($request->status, ['Draft'], true)) {
            throw new ForbiddenException(__('Only drafts can be edited.'));
        }
    }

    /**
     * Delete method
     *
     * @param string|null $id Request id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $request = $this->Requests->get($id);
        if ($this->Requests->delete($request)) {
            $this->Flash->success(__('The request has been deleted.'));
        } else {
            $this->Flash->error(__('The request could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }

    /**
     * Option to generate and download a PDF version of the request.
     * 
     * CakePDf configuiration required to make pdf download work. 
     * 
     * 'CakePdf' => [
     *      'engine' => [
     *      'className' => \CakePdf\Pdf\Engine\DompdfEngine::class,
     *  ],
     *  'orientation' => 'portrait',
     *  'margin' => ['top' => 15, 'bottom' => 15, 'left' => 15, 'right' => 15],
     *  ],
     */
    public function generatepdf($id = null )
    {
        $caseworker = $this->currentCaseworker();

        // no id means no request to render
        if ($id === null) {
            throw new \Cake\Http\Exception\NotFoundException(__('Request not found.'));
        }

        $request = $this->Requests->get($id, contain: [
            'PartnerAgencies',
            'Caseworkers',
            'RequestItems' => ['Items'],
        ]);

        // build pdf
        $view = new \CakePdf\View\PdfView(
            $this->request,
            $this->response,
            $this->getEventManager(),
            [
                'template' => 'pdf',
                'layout' => 'pdf',
                'pdfConfig' => [
                    'orientation' => 'portrait',
                    'margin' => ['top' => 15, 'bottom' => 15, 'left' => 15, 'right' => 15],
                ],
            ]
        );

        $view->set(compact('request'));

        $filename = 'request-' . ($request->request_reference ?? $request->request_id) . '.pdf';
        return $this->response
            ->withType('application/pdf')
            ->withDownload($filename)
            ->withStringBody($view->render());
    }
}
