<?php
declare(strict_types=1);

namespace App\Controller;

/**
 * Allocations Controller
 *
 * @property \App\Model\Table\AllocationsTable $Allocations
 */
class AllocationsController extends AppController
{
    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function index()
    {
        $this->viewBuilder()->setLayout('staff');
        $query = $this->Allocations->find()
            ->contain(['RequestItems']);
        $allocations = $this->paginate($query);

        $this->set(compact('allocations'));
    }

    /**
     * View method
     *
     * @param string|null $id Allocation id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $query = $this->fetchTable('Allocations')->find()
            ->contain(['RequestItems' => ['Requests' => ['Caseworkers', 'PartnerAgencies']]])
            ->orderBy(['Requests.submitted_at' => 'DESC']);

        if ($id !== null) {
            $allocations->where(['Allocations.item_id' => $id]);
        }

        $allocations = $allocations->all();
        $item = $id !== null ? $this->fetchTable('Items')->get($id) : null;

        $this->set(compact('allocations', 'item'));
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $allocation = $this->Allocations->newEmptyEntity();
        if ($this->request->is('post')) {
            $allocation = $this->Allocations->patchEntity($allocation, $this->request->getData());
            if ($this->Allocations->save($allocation)) {
                $this->Flash->success(__('The allocation has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The allocation could not be saved. Please, try again.'));
        }
        $requestItems = $this->Allocations->RequestItems->find('list', limit: 200)->all();
        $this->set(compact('allocation', 'requestItems'));
    }

    /**
     * Edit method
     *
     * @param string|null $id Allocation id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $allocation = $this->Allocations->get($id, contain: []);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $allocation = $this->Allocations->patchEntity($allocation, $this->request->getData());
            if ($this->Allocations->save($allocation)) {
                $this->Flash->success(__('The allocation has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The allocation could not be saved. Please, try again.'));
        }
        $requestItems = $this->Allocations->RequestItems->find('list', limit: 200)->all();
        $this->set(compact('allocation', 'requestItems'));
    }

    /**
     * Delete method
     *
     * @param string|null $id Allocation id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $allocation = $this->Allocations->get($id);
        if ($this->Allocations->delete($allocation)) {
            $this->Flash->success(__('The allocation has been deleted.'));
        } else {
            $this->Flash->error(__('The allocation could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }

    /**
     * Get list of requested items with a pending status.
     */
    public function allocate($itemId = null)
    {
        $this->Flash->success(__('Item allocated.'));
        return $this->redirect(['action' => 'view', $claim->item_id]);
    }

    /**
     *
     */
}
