<?php
declare(strict_types=1);

namespace App\Controller;

/**
 * RequestItems Controller
 *
 * @property \App\Model\Table\RequestItemsTable $RequestItems
 */
class RequestItemsController extends AppController
{
    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function index()
    {
        $query = $this->RequestItems->find()
            ->contain(['Requests', 'Items']);
        $requestItems = $this->paginate($query);

        $this->set(compact('requestItems'));
    }

    /**
     * View method
     * View list of items that are currently being requested and have a pending status.
     */
    public function view()
    {
        $this->viewBuilder()->setLayout('staff');
        // Fetch Items table for query
        $items = $this->fetchTable('Items')->find()
            // Join Items with RequestItems to find items with Pending status
            ->innerJoinWith('RequestItems', function ($q) {
                return $q->where(['RequestItems.status' => 'Pending']);
            })
            // Group so item only appears once in table
            ->group(['Items.item_id'])
            ->orderBy(['Items.item_id' => 'ASC'])
            ->all();

        // Send list to template
        $this->set(compact('items'));
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $requestItem = $this->RequestItems->newEmptyEntity();
        if ($this->request->is('post')) {
            $requestItem = $this->RequestItems->patchEntity($requestItem, $this->request->getData());
            if ($this->RequestItems->save($requestItem)) {
                $this->Flash->success(__('The request item has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The request item could not be saved. Please, try again.'));
        }
        $requests = $this->RequestItems->Requests->find('list', limit: 200)->all();
        $items = $this->RequestItems->Items->find('list', limit: 200)->all();
        $this->set(compact('requestItem', 'requests', 'items'));
    }

    /**
     * Edit method
     *
     * @param string|null $id Request Item id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $requestItem = $this->RequestItems->get($id, contain: []);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $requestItem = $this->RequestItems->patchEntity($requestItem, $this->request->getData());
            if ($this->RequestItems->save($requestItem)) {
                $this->Flash->success(__('The request item has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The request item could not be saved. Please, try again.'));
        }
        $requests = $this->RequestItems->Requests->find('list', limit: 200)->all();
        $items = $this->RequestItems->Items->find('list', limit: 200)->all();
        $this->set(compact('requestItem', 'requests', 'items'));
    }

    /**
     * Delete method
     *
     * @param string|null $id Request Item id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $requestItem = $this->RequestItems->get($id);
        if ($this->RequestItems->delete($requestItem)) {
            $this->Flash->success(__('The request item has been deleted.'));
        } else {
            $this->Flash->error(__('The request item could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }

    /**
     * Details page for a specific item showing list of requests
     * that are requesting this item.
     */
    public function details($id = null)
    {
        $this->viewBuilder()->setLayout('staff');
        // Fetch Items table and get specific item based on ID given.
        $items = $this->fetchTable('Items');
        $item = $items->get($id);

        // Get all request items that have specific item and status Pending.
        $claims = $this->fetchTable('RequestItems')->find()
            ->where([
                'RequestItems.item_id' => $id,
                'RequestItems.status' => 'Pending',
            ])
            // Join caseworker and agency for attributes to be displayed.
            ->contain([
                'Requests' => [
                    'Caseworkers' => [
                        'fields' => ['user_id', 'first_name', 'last_name', 'email'],
                    ],
                    'PartnerAgencies' => [
                        'fields' => ['partner_agency_id', 'agency_name'],
                    ],
                ],
            ])
            // Order by oldest request (older requests auto get the lowest id)
            ->orderBy(['Requests.request_id' => 'ASC'])
            ->all();

        $this->set(compact('item', 'claims'));
    }
}
