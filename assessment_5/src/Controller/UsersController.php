<?php
declare(strict_types=1);

namespace App\Controller;

/**
 * Users Controller
 *
 * @property \App\Model\Table\UsersTable $Users
 */
class UsersController extends AppController
{
    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function index()
    {
        $query = $this->Users->find()
            ->contain(['PartnerAgencies']);
        $users = $this->paginate($query);

        $this->set(compact('users'));
    }

    /**
     * View method
     *
     * @param string|null $id User id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $user = $this->Users->get($id, contain: ['PartnerAgencies']);
        $this->set(compact('user'));
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $user = $this->Users->newEmptyEntity();
        if ($this->request->is('post')) {
            $user = $this->Users->patchEntity($user, $this->request->getData());
            if ($this->Users->save($user)) {
                $this->Flash->success(__('The user has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The user could not be saved. Please, try again.'));
        }
        $partnerAgencies = $this->Users->PartnerAgencies->find('list', limit: 200)->all();
        $this->set(compact('user', 'partnerAgencies'));
    }

    /**
     * Edit method
     *
     * @param string|null $id User id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $user = $this->Users->get($id);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $data = $this->request->getData();
            if (empty($data['password'])){
                unset($data['password']);
            }
            $user = $this->Users->patchEntity($user, $data);
            if ($this->Users->save($user)) {
                $this->Flash->success(__('The user has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The user could not be saved. Please, try again.'));
        }
        $partnerAgencies = $this->Users->PartnerAgencies->find('list', limit: 200)->all();
        $this->set(compact('user', 'partnerAgencies'));
    }

    /**
     * Delete method
     *
     * @param string|null $id User id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $user = $this->Users->get($id);
        if ($this->Users->delete($user)) {
            $this->Flash->success(__('The user has been deleted.'));
        } else {
            $this->Flash->error(__('The user could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }

    /**
     * Exempts login page from authentication check.
     */
    public function beforeFilter(\Cake\Event\EventInterface $event)
    {
        parent::beforeFilter($event);
        $this->Authentication->allowUnauthenticated(['login']);
    }

    /**
     * Display login form and process it.
     * Validate that user's account is active.
     * If caseworker, validate that agency is active.
     */
    public function login()
    {
        $this->request->allowMethod(['get', 'post']);

        $errors = [];
        $email = '';

        if ($this->request->is('post')) {
            $rawEmail = $this->request->getData('email');
            $password = $this->request->getData('password');

            $email = is_string($rawEmail) ? $rawEmail : '';

            if (trim($email) === '') {
                $errors['email'] = 'This field cannot be empty.';
            } elseif (
                filter_var($email, FILTER_VALIDATE_EMAIL) === false
            ) {
                $errors['email'] = 'Enter a valid email address.';
            }

            // Do not trim passwords.
            if (!is_string($password) || $password === '') {
                $errors['password'] = 'This field cannot be empty.';
            }
        }

        // Make these available even when account checks reject login.
        $this->set(compact('errors', 'email'));

        if ($errors) {
            return;
        }

        $result = $this->Authentication->getResult();

        if ($result !== null && $result->isValid()) {
            $identity = $this->Authentication->getIdentity();
            $user = $identity->getOriginalData();

            $user = $this->Users->get(
                $user->user_id,
                contain: ['PartnerAgency']
            );

            // Check user account status is Active.
            if ($user->account_status !== 'Active') {
                return $this->rejectLogin();
            }

            // If user is Caseworker, check partner agency status is Active.
            if ($user->role === 'Caseworker') {
                $agency = $user->partner_agency;

                if (!$agency || $agency->status !== 'Active') {
                    return $this->rejectLogin();
                }
            }

            // Redirect based on role
            $default = $user->role === 'Staff'
                ? ['controller' => 'Users', 'action' => 'staffDashboard']
                : ['controller' => 'Users', 'action' => 'caseworkerDashboard'];

            return $this->redirect($default);
        }

        // Show this only after an unsuccessful submission.
        if ($this->request->is('post')) {
            $this->Flash->error(__('Invalid email or password.'));
        }
    }

    /**
     * Reject user's login attempt.
     * Display user friendly error message.
     */
    private function rejectLogin()
    {
        $this->Authentication->logout();
        $this->Flash->error(__('Invalid email or password.'));
        return null;
    }

    /**
     * Staff Dashboard
     */

    public function staffDashboard()
    {
        $this->viewBuilder()->setLayout('staff');
        // Only active staff can access the dashboard.
        $identity = $this->request->getAttribute('identity');

        if (
            $identity === null ||
            $identity->get('role') !== 'Staff' ||
            $identity->get('account_status') !== 'Active'
        ) {
            throw new \Cake\Http\Exception\ForbiddenException(
                'Staff access required.'
            );
        }

        // Load existing tables.
        $itemsTable = $this->fetchTable('Items');
        $requestsTable = $this->fetchTable('Requests');
        $allocationsTable = $this->fetchTable('Allocations');

        // Item status counts.
        $itemStatuses = [
            'submittedItems' => 'Submitted',
            'underReviewItems' => 'Under review',
            'awaitingArrivalItems' => 'Accepted - awaiting arrival',
            'availableItems' => 'Available',
            'allocatedItems' => 'Allocated',
        ];

        $counts = [];

        foreach ($itemStatuses as $key => $status) {
            $counts[$key] = $itemsTable->find()
                ->where(['Items.status' => $status])
                ->count();
        }

        // Caseworker request counts.
        $counts['submittedRequests'] = $requestsTable->find()
            ->where(['Requests.status' => 'Submitted'])
            ->count();

        $counts['partiallyAllocatedRequests'] = $requestsTable->find()
            ->where(['Requests.status' => 'Partially allocated'])
            ->count();

        // Current calendar month.
        $monthStart = (new \DateTimeImmutable(
            'first day of this month 00:00:00'
        ))->format('Y-m-d H:i:s');

        $nextMonth = (new \DateTimeImmutable(
            'first day of next month 00:00:00'
        ))->format('Y-m-d H:i:s');


        // Monthly allocation events.
        // Confirm these column names against your database.

        $allocationDates = [
            'confirmedAllocations' => 'allocated_at',
            'collectedAllocations' => 'collected_at',
            'expiredAllocations' => 'expired_at',
        ];

        foreach ($allocationDates as $key => $dateField) {
            $counts[$key] = $allocationsTable->find()
                ->where([
                    "Allocations.$dateField >=" => $monthStart,
                    "Allocations.$dateField <" => $nextMonth,
                ])
                ->count();
        }


        $this->set(compact('counts'));
    }


    /**
     * Caseworker Dashboard
     */
    public function caseworkerDashboard()
    {
        $this->viewBuilder()->setLayout('caseworker');
        $identity = $this->Authentication->getIdentity();
        $caseworker = $identity->getOriginalData();

        // Double check only caseworker role, account and agency status.
        if ($caseworker->role !== 'Caseworker' || $caseworker->account_status !== 'Active'){
            throw new \Cake\Http\Exception\ForbiddenException(__('Caseworker access only.'));
        }

        $caseworker = $this->Users->get($caseworker->user_id, contain: ['PartnerAgency']);
        $agency = $caseworker->partner_agency;

        if (!$agency || $agency->status !== 'Active'){
            throw new \Cake\Http\Exception\ForbiddenException(__('Your partner agency is not active.'));
        }

        // Server-side filtering for Category, Item Type, Condition
        $itemsTable = $this->fetchTable('Items');
        $category = (string)$this->request->getQuery('category', '');
        $item_type = (string)$this->request->getQuery('item_type', '');
        $condition = (string)$this->request->getQuery('`condition`', '');
        $search = trim((string)$this->request->getQuery('q'));

        // Table only includes items that have the Available status
        $query = $itemsTable->find()
            ->where([
                'Items.status' => 'Available',
            ])
            ->orderAsc('Items.category');

        // Filter category
        if (in_array($category, ['Furniture', 'Appliance'], true)){
            $query->where(['Items.category' => $category]);
        }

        // Filter item
        if ($item_type !== ''){
            $query->where(['Items.item_type' => $item_type]);
        }

        // Item dropdown filter, select from item types present in the table
        $typeOptions = $itemsTable->find()
            ->select(['item_type'])
            ->where([
                'status' => 'Available',
                'category IN' => ['Furniture', 'Appliance'],
                '`Items`.`item_type` IS NOT' => null,
            ])
            ->distinct(['item_type'])
            ->orderAsc('item_type')
            ->all()
            ->combine('item_type', 'item_type')
            ->toArray();

        // Filter condition
        if ($condition !== ''){
            $query->where(['Items.condition' => $condition]);
        }

        // Condition dropdown filter, select from conditions present in the table
        $conditionOptions = $itemsTable->find()
            ->select(['Items.condition'])
            ->where([
                'status' => 'Available',
                'category IN' => ['Furniture', 'Appliance'],
                'Items.condition IS NOT' => null,
            ])
            ->distinct(['Items.condition'])
            ->orderAsc('Items.condition')
            ->all()
            ->combine('condition', 'condition')
            ->toArray();

        $items = $this->paginate($query, ['limit' => 12]);
        $cartItemIds = $this->fetchTable('CartItems')->find()
            ->where(['CartItems.user_id' => $caseworker->user_id])
            ->all()
            ->extract('item_id')
            ->toArray();
        $cartCount = count($cartItemIds);

        $this->set(compact(
            'items', 'caseworker', 'agency', 'cartCount', 'cartItemIds',
            'category', 'item_type', 'typeOptions', 'condition', 'conditionOptions'
        ));
        $this->viewBuilder()->setTemplate('caseworker_dashboard');
    }

    /**
     * End session.
     * Log user out and return them to login page.
     */
    public function logout()
    {
        $this->Authentication->logout();
        return $this->redirect(['action' => 'login']);
    }


    public function viewCaseworker($id = null)
    {
        $this->viewBuilder()->setLayout('staff');

        $caseworker = $this->fetchTable('Users')->get($id);

        if ($caseworker->role !== 'Caseworker') {
            throw new \Cake\Http\Exception\NotFoundException(
                'Caseworker not found.'
            );
        }

        $agency = null;

        if ($caseworker->partner_agency_id !== null) {
            $agency = $this->fetchTable('PartnerAgencies')
                ->get($caseworker->partner_agency_id);
        }

        $requests = $this->fetchTable('Requests')
            ->find()
            ->where([
                'Requests.caseworker_id' => $caseworker->user_id
            ])
            ->orderBy(['Requests.request_id' => 'DESC'])
            ->all();

        $this->set(compact('caseworker', 'agency', 'requests'));
    }



    public function caseworkers()
    {
        $this->viewBuilder()->setLayout('staff');

        $caseworkers = $this->fetchTable('Users')
            ->find()
            ->contain(['PartnerAgency'])
            ->where(['Users.role' => 'Caseworker'])
            ->orderBy(['Users.first_name' => 'ASC'])
            ->all();

        $this->set(compact('caseworkers'));
    }


}
