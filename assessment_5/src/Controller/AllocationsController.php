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
     * Current user (staff)
     */
    protected function currentStaff(): \App\Model\Entity\User
    {
        $identity = $this->Authentication->getIdentity();
        // Check user has logged in first b4 continuing.
        if (!$identity) {
            throw new \Cake\Http\Exception\ForbiddenException(__('Please log in.'));
        }
        $user = $identity->getOriginalData();
        // Check user role is caseworker and has active account.
        if ($user->role !== 'Staff' || $user->account_status !== 'Active'){
            throw new \Cake\Http\Exception\ForbiddenException(__('Staff access only.'));
        }

        // return identity
        return $this->fetchTable('Users')->get(
            $user->user_id,
        );
    }

    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */

    public function index()
    {
        $this->currentStaff();
        $this->viewBuilder()->setLayout('staff');

        $query = $this->Allocations->find()
            ->contain(['RequestItems']);

        $allocations = $this->paginate($query);

        // Collect staff IDs from allocations on this page
        $staffIds = [];

        foreach ($allocations as $allocation) {
            if ($allocation->allocated_by !== null) {
                $staffIds[] = $allocation->allocated_by;
            }
        }

        $staffIds = array_unique($staffIds);
        $staffNames = [];

        if (!empty($staffIds)) {
            $staffUsers = $this->fetchTable('Users')
                ->find()
                ->where(['Users.user_id IN' => $staffIds])
                ->all();

            foreach ($staffUsers as $user) {
                $staffNames[$user->user_id] = trim(
                    $user->first_name . ' ' . $user->last_name
                );
            }
        }

        $this->set(compact('allocations', 'staffNames'));
    }


    /**
     * View method
     *
     * @param string|null $id Allocation id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */

    /**
     * View a single allocation.
     *
     * @param string|null $id Allocation ID.
     * @return void
     */

    public function view($id = null)
    {
        $this->currentStaff();
        $this->viewBuilder()->setLayout('staff');

        $allocation = $this->Allocations->get($id, contain: [
            'RequestItems' => [
                'Requests' => [
                    'Caseworkers',
                    'PartnerAgencies',
                ],
            ],
        ]);

        // Furniture item linked to the selected request item
        $item = $this->fetchTable('Items')->get(
            $allocation->request_item->item_id
        );

        // Staff member who confirmed the allocation
        $staff = null;

        if ($allocation->allocated_by !== null) {
            $staff = $this->fetchTable('Users')
                ->find()
                ->where([
                    'Users.user_id' => $allocation->allocated_by,
                ])
                ->first();
        }

        $this->set(compact('allocation', 'item', 'staff'));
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
        $this->currentStaff();
        $this->viewBuilder()->setLayout('staff');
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
     * Alocate a request item to a request.
     *
     */

    public function allocate($requestItemId = null)
    {
        $this->request->allowMethod(['post']);

        $staffId = $this->currentStaff()->user_id;

        $requestItems = $this->fetchTable('RequestItems');
        $items = $this->fetchTable('Items');
        $allocations = $this->fetchTable('Allocations');

        $conn = $requestItems->getConnection();

        try {
            $conn->transactional(function () use (
                $requestItemId,
                $requestItems,
                $items,
                $allocations,
                $staffId
            ) {
                // Get the selected request item.
                $claim = $requestItems->get($requestItemId);

                // Lock the inventory item to prevent double allocation.
                $item = $items->find()
                    ->where(['Items.item_id' => $claim->item_id])
                    ->epilog('FOR UPDATE')
                    ->firstOrFail();

                if ($item->status !== 'Available') {
                    throw new \RuntimeException(
                        'This furniture item is no longer available.'
                    );
                }

                if ($claim->status !== 'Pending') {
                    throw new \RuntimeException(
                        'This request item is no longer pending.'
                    );
                }

                // Find the other caseworkers' pending requests
                // BEFORE updating their statuses.
                $competingRequests = $requestItems->find()
                    ->select(['request_id'])
                    ->where([
                        'item_id' => $item->item_id,
                        'status' => 'Pending',
                        'request_item_id !=' => $claim->request_item_id,
                    ])
                    ->distinct()
                    ->all()
                    ->extract('request_id')
                    ->toList();

                // Allocate the selected request item.
                $claim->status = 'Allocated';
                $requestItems->saveOrFail($claim);

                // Update inventory item status.
                $item->status = 'Allocated';
                $items->saveOrFail($item);

                // Cancel all other pending claims for the same item.
                $requestItems->updateAll(
                    ['status' => 'Cancelled - allocated elsewhere'],
                    [
                        'item_id' => $item->item_id,
                        'status' => 'Pending',
                        'request_item_id !=' => $claim->request_item_id,
                    ]
                );

                // Create allocation record.
                $allocation = $allocations->newEmptyEntity();

                $allocation->request_item_id = $claim->request_item_id;
                $allocation->status = 'Allocated';

                $now = new \Cake\I18n\FrozenTime();

                $allocation->allocated_at = $now;
                $allocation->pickup_deadline = $now->addHours(72);
                $allocation->allocated_by = $staffId;

                $allocations->saveOrFail($allocation);

                // Refresh the successful caseworker's request.
                $this->refreshRequestStatus((int)$claim->request_id);

                // Refresh every affected caseworker's request.
                foreach ($competingRequests as $requestId) {
                    $this->refreshRequestStatus((int)$requestId);
                }
            });

            $this->Flash->success(
                'Item allocated successfully. Competing requests have been cancelled.'
            );

        } catch (\RuntimeException $e) {
            $this->Flash->error($e->getMessage());

        } catch (\Throwable $e) {
            \Cake\Log\Log::error(
                'Allocation failed: ' . $e->getMessage()
            );

            $this->Flash->error(
                'Unable to allocate the item. Please try again.'
            );
        }

        return $this->redirect([
            'controller' => 'RequestItems',
            'action' => 'view',
        ]);
    }


    /**
     * Set request status based on its request items' statuses.
     * Some allocated -> Partially allocated,
     * All allocated -> Ready for Pickup,
     * All cancelled -> Cancelled
     */
    protected function refreshRequestStatus(int $requestId): void
    {
        $requestItems = $this->fetchTable('RequestItems');
        $requests = $this->fetchTable('Requests');

        // total request items for this request
        $total = $requestItems->find()
            ->where(['request_id' => $requestId])
            ->count();

        // request has no items
        if ($total === 0) {
            return;
        }

        // count how many request items are allocated and how many cancelled
        $allocated = $requestItems->find()
            ->where(['request_id' => $requestId, 'status' => 'Allocated'])
            ->count();

        $cancelled = $requestItems->find()
            ->where(['request_id' => $requestId, 'status' => 'Cancelled - allocated elsewhere'])
            ->count();

        if ($cancelled === $total) {
            // every item cancelled
            $status = 'Cancelled';
        } elseif ($allocated === $total) {
            $status = 'Ready for pickup';
        } elseif ($allocated > 0) {
            $status = 'Partially allocated';
        } else {
            // nothing allocated yet, leave the request as it was
            return;
        }

        $request = $requests->get($requestId);
        $request->status = $status;
        $requests->saveOrFail($request);
    }
}
