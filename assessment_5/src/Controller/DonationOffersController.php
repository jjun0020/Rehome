<?php
declare(strict_types=1);

namespace App\Controller;

/**
 * DonationOffers Controller
 *
 * @property \App\Model\Table\DonationOffersTable $DonationOffers
 */
class DonationOffersController extends AppController
{
    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function index()
    {
        $query = $this->DonationOffers->find();
        $donationOffers = $this->paginate($query);

        $this->set(compact('donationOffers'));
    }

    /**
     * View method
     *
     * @param string|null $id Donation Offer id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $donationOffer = $this->DonationOffers->get($id, contain: []);
        $this->set(compact('donationOffer'));
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $donationOffer = $this->DonationOffers->newEmptyEntity();
        if ($this->request->is('post')) {
            $donationOffer = $this->DonationOffers->patchEntity($donationOffer, $this->request->getData());
            if ($this->DonationOffers->save($donationOffer)) {
                $this->Flash->success(__('The donation offer has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The donation offer could not be saved. Please, try again.'));
        }
        $this->set(compact('donationOffer'));
    }

    /**
     * Edit method
     *
     * @param string|null $id Donation Offer id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $donationOffer = $this->DonationOffers->get($id, contain: []);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $donationOffer = $this->DonationOffers->patchEntity($donationOffer, $this->request->getData());
            if ($this->DonationOffers->save($donationOffer)) {
                $this->Flash->success(__('The donation offer has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The donation offer could not be saved. Please, try again.'));
        }
        $this->set(compact('donationOffer'));
    }

    /**
     * Delete method
     *
     * @param string|null $id Donation Offer id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $donationOffer = $this->DonationOffers->get($id);
        if ($this->DonationOffers->delete($donationOffer)) {
            $this->Flash->success(__('The donation offer has been deleted.'));
        } else {
            $this->Flash->error(__('The donation offer could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
