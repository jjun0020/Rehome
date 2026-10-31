<?php
declare(strict_types=1);

namespace App\Controller;

/**
 * PartnerAgencies Controller
 *
 * @property \App\Model\Table\PartnerAgenciesTable $PartnerAgencies
 */
class PartnerAgenciesController extends AppController
{
    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function index()
    {
        $query = $this->PartnerAgencies->find();
        $partnerAgencies = $this->paginate($query);

        $this->set(compact('partnerAgencies'));
    }

    /**
     * View method
     *
     * @param string|null $id Partner Agency id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $partnerAgency = $this->PartnerAgencies->get($id, contain: []);
        $this->set(compact('partnerAgency'));
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $partnerAgency = $this->PartnerAgencies->newEmptyEntity();
        if ($this->request->is('post')) {
            $partnerAgency = $this->PartnerAgencies->patchEntity($partnerAgency, $this->request->getData());
            if ($this->PartnerAgencies->save($partnerAgency)) {
                $this->Flash->success(__('The partner agency has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The partner agency could not be saved. Please, try again.'));
        }
        $this->set(compact('partnerAgency'));
    }

    /**
     * Edit method
     *
     * @param string|null $id Partner Agency id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $partnerAgency = $this->PartnerAgencies->get($id, contain: []);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $partnerAgency = $this->PartnerAgencies->patchEntity($partnerAgency, $this->request->getData());
            if ($this->PartnerAgencies->save($partnerAgency)) {
                $this->Flash->success(__('The partner agency has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The partner agency could not be saved. Please, try again.'));
        }
        $this->set(compact('partnerAgency'));
    }

    /**
     * Delete method
     *
     * @param string|null $id Partner Agency id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $partnerAgency = $this->PartnerAgencies->get($id);
        if ($this->PartnerAgencies->delete($partnerAgency)) {
            $this->Flash->success(__('The partner agency has been deleted.'));
        } else {
            $this->Flash->error(__('The partner agency could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
