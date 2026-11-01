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

            if ($user->account_status !== 'Active') {
                return $this->rejectLogin();
            }

            if ($user->role === 'Caseworker') {
                $agency = $user->partner_agency;

                if (!$agency || $agency->status !== 'Active') {
                    return $this->rejectLogin();
                }
            }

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
        // Ensure that only caseworker role users can see this page.
        $identity = $this->request->getAttribute('identity');
        if ($identity->role !== 'Caseworker') {
            throw new \Cake\Http\Exception\ForbiddenException();
        }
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

}
