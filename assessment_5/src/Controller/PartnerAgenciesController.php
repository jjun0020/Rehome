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
        $this->viewBuilder()->setLayout('staff');

        $agencies = $this->PartnerAgencies
            ->find()
            ->orderBy(['PartnerAgencies.partner_agency_id' => 'DESC'])
            ->all();

        $this->set(compact('agencies'));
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
        $this->viewBuilder()->setLayout('staff');

        $agency = $this->PartnerAgencies->get($id);

        $caseworkers = $this->fetchTable('Users')
            ->find()
            ->where([
                'Users.partner_agency_id' => $agency->partner_agency_id,
                'Users.role' => 'Caseworker',
            ])
            ->orderBy(['Users.first_name' => 'ASC'])
            ->all();

        $requests = $this->fetchTable('Requests')
            ->find()
            ->contain(['Caseworkers'])
            ->where([
                'Requests.partner_agency_id' => $agency->partner_agency_id,
            ])
            ->orderBy(['Requests.request_id' => 'DESC'])
            ->all();

        $this->set(compact('agency', 'caseworkers', 'requests'));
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
