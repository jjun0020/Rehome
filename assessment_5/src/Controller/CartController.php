<?php
declare(strict_types=1);

namespace App\Controller;

/**
 * Cart Controller
 *
 * 
 */
class CartController extends AppController
{
    /**
     * View items in cart.
     */
    public function view()
    {
        $identity = $this->Authentication->getIdentity();
        $caseworker = $identity->getOriginalData();

        if ($caseworker->role !== 'Caseworker' || $caseworker->account_status !== 'Active') {
            throw new \Cake\Http\Exception\ForbiddenException(__('Caseworker access only.'));
        }

        $cart = $this->request->getSession()->read('Cart') ?? [];

        // Load items currently in the cart, recheck eligibility.
        $items = [];
        if ($cart) {
            $items = $this->fetchTable('Items')->find()
                ->where(['Items.item_id IN' => array_values($cart)])
                ->contain(['DonationOffers' => function ($q) {
                    return $q->select(['DonationOffers.donation_offer_id']);
                }])
                ->all()
                ->indexBy('item_id')
                ->toArray();
        }

        $this->set(compact('items', 'cart'));
    }

    /**
     * Add item to cart.
     */
    public function add(int $id)
    {
        $this->request->allowMethod(['post']);

        $itemsTable = $this->fetchTable('Items');

        $item = $itemsTable->find()
            ->where(['Items.item_id' => $id, 'Items.status' => 'Available'])
            ->first();

        if (!$item) {
            $this->Flash->error(__('That item is no longer available.'));
            return $this->redirect(['controller' => 'Users', 'action' => 'caseworkerDashboard']);
        }

        $cart = $this->request->getSession()->read('Cart') ?? [];
        $cart[$item->item_id] = $item->item_id;
        $this->request->getSession()->write('Cart', $cart);

        $this->Flash->success(__('Added to cart.'));
        return $this->redirect(['controller' => 'Users', 'action' => 'caseworkerDashboard']);
    }

    /**
     * Remove item from cart.
     */
    public function remove(int $id)
    {
        $this->request->allowMethod(['post']);
        $cart = $this->request->getSession()->read('Cart') ?? [];
        unset($cart[$id]);
        $this->request->getSession()->write('Cart', $cart);
        $this->Flash->success(__('Item removed from cart.'));
        return $this->redirect(['action' => 'view']);
    }
}