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
     * Add method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $identity = $this->Authentication->getIdentity();
        $caseworker = $identity->getOriginalData();

        $cart = $this->request->getSession()->read('Cart') ?? [];

        if ($this->request->is('post')) {
            if (empty($cart)) {
                $this->Flash->error(__('Your cart is empty.'));
                return $this->redirect(['action' => 'add']);
            }

            // Refetch every cart item and check eligibility now.
            $items = $this->Requests->RequestItems->Items->find()
                ->where(['Items.item_id IN' => array_values($cart)])
                ->all()
                ->indexBy('item_id')
                ->toArray();

            $problems = [];
            foreach ($cart as $itemId) {
                if (!isset($items[$itemId])) {
                    $problems[] = __('Item #{0} no longer exists.', $itemId);
                } elseif ($items[$itemId]->review_status !== 'Available') {
                    $problems[] = __('"{0}" is now {1} and cannot be requested.',
                        $items[$itemId]->item_type,
                        $items[$itemId]->status);
                }
            }

            if ($problems) {
                foreach ($problems as $p) {
                    $this->Flash->error($p);
                }
                // Keep the cart so the caseworker can remove the bad lines.
                return $this->redirect(['action' => 'add']);
            }

            $request = $this->Requests->newEmptyEntity();

            // Caseworker and agency come from the session not the form.
            $data = $this->request->getData();
            unset($data['caseworker_id'], $data['partner_agency_id']);

            $data['caseworker_id'] = $caseworker->user_id;
            $data['partner_agency_id'] = $caseworker->partner_agency_id;
            $data['status'] = 'Submitted';
            $data['submitted_at'] = \Cake\I18n\DateTime::now();

            $request = $this->Requests->patchEntity($request, $data, [
                'associated' => ['RequestItems'],
            ]);

            // Build request lines from the verified items.
            $request->request_items = [];
            foreach ($cart as $itemId) {
                $request->request_items[] = $this->Requests->RequestItems->newEntity([
                    'item_id' => $itemId,
                    'status' => 'Requested',
                ]);
            }

            if ($this->Requests->save($request, ['associated' => ['RequestItems']])) {
                $this->request->getSession()->delete('Cart');
                $this->Flash->success(__('Request {0} submitted.', $request->reference));
                return $this->redirect(['action' => 'view', $request->request_id]);
            }

            $this->Flash->error(__('The request could not be saved. Please check the highlighted fields.'));
        }

        $this->set(compact('cart'));
    }

    /**
     * Edit method
     *
     * @param string|null $id Request id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $request = $this->Requests->get($id, contain: []);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $request = $this->Requests->patchEntity($request, $this->request->getData());
            if ($this->Requests->save($request)) {
                $this->Flash->success(__('The request has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The request could not be saved. Please, try again.'));
        }
        $caseworkers = $this->Requests->Caseworkers->find('list', limit: 200)->all();
        $partnerAgencies = $this->Requests->PartnerAgencies->find('list', limit: 200)->all();
        $this->set(compact('request', 'caseworkers', 'partnerAgencies'));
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
