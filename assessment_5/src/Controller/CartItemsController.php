<?php
declare(strict_types=1);

namespace App\Controller;

use App\Model\Entity\User;

/**
 * CartItems Controller
 *
 * @property \App\Model\Table\CartItemsTable $CartItems
 * @property \Authorization\Controller\Component\AuthorizationComponent $Authorization
 */
class CartItemsController extends AppController
{
    /**
     * Initialize controller
     *
     * @return void
     */
    public function initialize(): void
    {
        parent::initialize();

        $this->loadComponent('Authorization.Authorization');
    }

    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function index()
    {
        $query = $this->CartItems->find()
            ->contain(['Users', 'Items']);
        $query = $this->Authorization->applyScope($query);
        $cartItems = $this->paginate($query);

        $this->set(compact('cartItems'));
    }

    /**
     * Return logged in caseworker user identity
     */
    public function currentCaseworker()
    {
        $identity = $this->Authentication->getIdentity();
        $user = $identity->getOriginalData();

        if ($user->role !== 'Caseworker' || $user->account_status !== 'Active') {
            throw new ForbiddenException(__('Caseworker access only.'));
        }

        return $user;
    }

    /**
     * View method
     *
     * @param string|null $id Cart Item id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view()
    {
        $this->viewBuilder()->setLayout('caseworker');
        $user = $this->currentCaseworker();

        $cartItems = $this->CartItems->find()
            ->where(['CartItems.user_id' => $user->user_id])
            ->contain([
                'Items' => [
                    'DonationOffers' => function ($q) {
                        return $q->select(['DonationOffers.donation_offer_id']);
                    },
                ],
            ])
            ->orderAsc('CartItems.cart_item_id')
            ->all();

        $this->set(compact('cartItems', 'user'));
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
    public function add(int $id)
    {
        $this->request->allowMethod(['post']);
        $user = $this->currentCaseworker();

        $item = $this->fetchTable('Items')->find()
            ->where(['Items.item_id' => $id, 'Items.status' => 'Available'])
            ->first();

        if (!$item) {
            $this->Flash->error(__('That item is no longer available.'));
            return $this->redirect(['controller' => 'Users', 'action' => 'caseworkerDashboard']);
        }

        if (!$this->CartItems->exists(['user_id' => $user->user_id, 'item_id' => $id])) {
            $row = $this->CartItems->newEmptyEntity();
            $row->user_id = $user->user_id;
            $row->item_id = $id;

            if ($this->CartItems->save($row)) {
                $this->Flash->success(__('Added to cart.'));
            } else {
                $this->Flash->error(__('Could not add that item to your cart.'));
            }
        } else {
            $this->Flash->success(__('That item is already in your cart.'));
        }

        return $this->redirect(['controller' => 'Users', 'action' => 'caseworkerDashboard']);
    }

    /**
     * Remove method
     *
     */
    public function remove(int $id)
    {
        $this->request->allowMethod(['post']);
        $user = $this->currentCaseworker();

        $deleted = $this->CartItems->deleteAll([
            'user_id' => $user->user_id,
            'item_id' => $id,
        ]);

        $deleted
            ? $this->Flash->success(__('Item removed from cart.'))
            : $this->Flash->error(__('That item was not in your cart.'));

        return $this->redirect(['action' => 'view']);
    }
}
