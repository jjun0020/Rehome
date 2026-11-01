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
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function index()
    {
        $this->viewBuilder()->setLayout('staff');
        $query = $this->Requests->find()
            ->contain(['Caseworkers', 'PartnerAgencies']);
        $requests = $this->paginate($query);

        $this->set(compact('requests'));
    }

    /**
     * View method
     *
     * @param string|null $id Request id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $request = $this->Requests->get($id, contain: ['Caseworkers', 'PartnerAgencies']);
        $this->set(compact('request'));
    }

    /**
     * Return current caseworker user identity.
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
        // If user has no partner_agency, reload it with the association.
        return $this->fetchTable('Users')->get(
            $user->user_id,
            contain: ['PartnerAgency']
        );
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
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

        $cartItems = $this->fetchTable('CartItems')->find()
            ->where(['CartItems.user_id' => $caseworker->user_id])
            ->contain(['Items'])
            ->all()
            ->toArray();

        $request = $this->Requests->newEmptyEntity();

        if ($this->request->is('post')) {
            $action = $this->request->getData('action') === 'submit' ? 'submit' : 'save_draft';
            $data = $this->request->getData();
            if (isset($data['status']) && !array_key_exists($data['status'], self::STATUSES)) {
                throw new \Cake\Http\Exception\BadRequestException(__('Invalid request status.'));
            }
            unset(
                $data['caseworker_id'],
                $data['partner_agency_id'],
                $data['status'],
                $data['action']
            );
            $request = $this->Requests->patchEntity($request, $data, [
                'fields' => [
                    'client_household_suburb',
                    'priority',
                    'relevant_circumstances',
                    'transport_constraints',
                ],
            ]);
            $request->caseworker_id = $caseworker->user_id;
            $request->partner_agency_id = $agency->partner_agency_id;

            // A draft needs no cart and no eligibility check.
            if ($action === 'save_draft') {
                $request->status = 'Draft';

                if ($this->Requests->save($request)) {
                    $this->Flash->success(__('Draft saved.'));
                    return $this->redirect(['action' => 'edit', $request->request_id]);
                }

                $this->Flash->error(__('The draft could not be saved.'));
            } else {
                // Submit request
                if (empty($cartItems)) {
                    $this->Flash->error(__('Your cart is empty.'));
                    return $this->redirect(['controller' => 'CartItems', 'action' => 'view']);
                }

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
                            $item->item_name, $item->status);
                        continue;
                    }
                    if (!in_array($item->category, ['Furniture', 'Appliance'], true)) {
                        $problems[] = __('"{0}" is not in an eligible category.', $item->item_name);
                        continue;
                    }

                    $validItems[] = $item;
                }

                if ($problems) {
                    foreach ($problems as $problem) {
                        $this->Flash->error($problem);
                    }
                    return $this->redirect(['controller' => 'CartItems', 'action' => 'view']);
                }

                if ($request->getErrors()) {
                    $this->set(compact('request', 'caseworker', 'agency', 'cartItems'));
                    return;
                }

                $request->status = 'Submitted';
                $request->submitted_at = new \Cake\I18n\FrozenTime();

                $saved = $this->Requests->getConnection()->transactional(function () use (
                    $request, $validItems, $caseworker
                ) {
                    if (!$this->Requests->save($request)) {
                        $this->Flash->error(__('Save failed: {0}',
                            json_encode($request->getErrors()) ?: 'no validation errors, likely a database constraint'));
                        return false;
                    }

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
     * Option to generate and download a PDF version of the request form.
     */
    public function pdf(int $id)
    {
        $identity = $this->Authentication->getIdentity();
        $user = $identity->getOriginalData();

        $request = $this->Requests->get($id, contain: [
            'Caseworkers' => ['PartnerAgency'],
            'RequestItems' => ['Items'],
        ]);

        // Ownership check: own request, or staff.
        if ($user->role !== 'Staff' && $request->caseworker_id !== $user->user_id) {
            throw new \Cake\Http\Exception\ForbiddenException(__('You cannot view this request.'));
        }

        $this->viewBuilder()
            ->setTemplate('pdf')
            ->setLayout('pdf')
            ->setClassName('CakePdf.Pdf')
            ->setOption('pdfConfig', [
                'orientation' => 'portrait',
                'margin' => ['top' => 15, 'bottom' => 15, 'left' => 15, 'right' => 15],
            ]);

        $this->set(compact('request'));
        $this->set('isStaff', $user->role === 'Staff');
        }
}
