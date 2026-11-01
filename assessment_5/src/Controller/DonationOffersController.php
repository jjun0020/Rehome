<?php
declare(strict_types=1);

namespace App\Controller;

use App\Model\Table\DonationOffersTable;
use Cake\Event\EventInterface;
use Cake\Log\Log;

class DonationOffersController extends AppController
{
    public function beforeFilter(EventInterface $event): void
    {
        parent::beforeFilter($event);

        // Allow dynamic item fields without disabling CSRF protection.
        if ($this->components()->has('FormProtection')) {
            $this->FormProtection->setConfig(
                'unlockedFields',
                ['items']
            );
        }

        // Donors do not need to log in to submit an offer.
        if ($this->components()->has('Authentication')) {
            $this->Authentication->allowUnauthenticated(['add']);
        }
    }

    public function add()
    {
        $this->request->allowMethod(['get', 'post']);

        $this->viewBuilder()->disableAutoLayout();

        /** @var \App\Model\Table\DonationOffersTable $offers */
        $offers = $this->fetchTable('DonationOffers');

        $values = [
            'can_deliver' => '0',
            'items' => [[]],
        ];

        $errors = [];

        if ($this->request->is('post')) {
            $raw = (array)$this->request->getData();

            // Only accept public offer fields.
            $values = $this->pick(
                $raw,
                DonationOffersTable::OFFER_FIELDS
            );

            $values['acknowledge'] =
                $raw['acknowledge'] ?? '0';

            $values['items'] = [];

            $rows = $raw['items'] ?? null;

            if (
                is_array($rows)
                && array_is_list($rows)
                && count($rows) <= DonationOffersTable::MAX_ITEMS
            ) {
                foreach ($rows as $row) {
                    $values['items'][] = is_array($row)
                        ? $this->pick(
                            $row,
                            [
                                ...DonationOffersTable::ITEM_FIELDS,
                                'photo',
                            ]
                        )
                        : $row;
                }
            }

            // Validate the entire offer and all items before saving.
            $errors = $offers->validateDonationOffer($values);

            // Return validation errors without replacing the form.
            // The browser keeps the selected photos in their file inputs.
            if ($errors && $this->request->is('ajax')) {
                return $this->response
                    ->withStatus(422)
                    ->withType('application/json')
                    ->withStringBody(json_encode(
                        ['errors' => $errors],
                        JSON_THROW_ON_ERROR
                    ));
            }

            if (!$errors) {
                $createdPaths = [];

                try {
                    $items = $this->fetchTable('Items');

                    // Match your supplied database table and primary key.
                    $items->setTable('Items');
                    $items->setPrimaryKey('item_id');

                    if (
                        $offers->getConnection()
                        !== $items->getConnection()
                    ) {
                        throw new \RuntimeException(
                            'Both tables must use the same connection.'
                        );
                    }

                    // Keep donated-item photos outside public webroot.
                    $directory = ROOT
                        . DS . 'storage'
                        . DS . 'donation-images';

                    if (
                        !is_dir($directory)
                        && !mkdir($directory, 0700, true)
                        && !is_dir($directory)
                    ) {
                        throw new \RuntimeException(
                            'Could not create the photo directory.'
                        );
                    }

                    $preparedItems = [];

                    foreach ($values['items'] as $row) {
                        $extension = $offers->photoType(
                            $row['photo']
                        );

                        if ($extension === null) {
                            throw new \RuntimeException(
                                'Photo validation failed.'
                            );
                        }

                        $filename = bin2hex(random_bytes(24))
                            . '.' . $extension;

                        $absolutePath = $directory
                            . DS . $filename;

                        $createdPaths[] = $absolutePath;

                        $row['photo']->moveTo($absolutePath);

                        $itemData = $this->pick(
                            $row,
                            DonationOffersTable::ITEM_FIELDS
                        );

                        $itemData['image'] =
                            'donation-images/' . $filename;

                        $preparedItems[] = $itemData;
                    }

                    // Either the offer and every item save, or none do.
                    $offers->getConnection()->transactional(
                        function () use (
                            $offers,
                            $items,
                            $values,
                            $preparedItems
                        ): void {
                            $offerData = $this->pick(
                                $values,
                                DonationOffersTable::OFFER_FIELDS
                            );

                            // Validation already ran above.
                            $offer = $offers->newEntity(
                                $offerData,
                                [
                                    'validate' => false,
                                    'associated' => [],
                                    'accessibleFields' =>
                                        array_fill_keys(
                                            DonationOffersTable::OFFER_FIELDS,
                                            true
                                        ),
                                ]
                            );

                            $offers->saveOrFail(
                                $offer,
                                [
                                    'atomic' => false,
                                    'associated' => [],
                                ]
                            );

                            foreach ($preparedItems as $itemData) {
                                $item = $items->newEntity(
                                    $itemData,
                                    [
                                        'validate' => false,
                                        'associated' => [],
                                        'accessibleFields' =>
                                            array_fill_keys(
                                                [
                                                    ...DonationOffersTable::ITEM_FIELDS,
                                                    'image',
                                                ],
                                                true
                                            ),
                                    ]
                                );

                                // These values always come from the server.
                                $item->set(
                                    'donation_offer_id',
                                    $offer->get('donation_offer_id')
                                );

                                $item->set('status', 'Submitted');

                                $items->saveOrFail(
                                    $item,
                                    [
                                        'atomic' => false,
                                        'associated' => [],
                                    ]
                                );
                            }
                        }
                    );
                } catch (\Throwable $exception) {
                    // Remove files if the database save failed.
                    foreach ($createdPaths as $path) {
                        if (is_file($path)) {
                            @unlink($path);
                        }
                    }

                    Log::error(
                        'Donation offer save failed: '
                        . $exception->getMessage()
                    );

                    $errors['_form']['save'] =
                        'We could not save your offer. Please try again.';

                    if ($this->request->is('ajax')) {
                        return $this->response
                            ->withStatus(422)
                            ->withType('application/json')
                            ->withStringBody(json_encode(
                                ['errors' => $errors],
                                JSON_THROW_ON_ERROR
                            ));
                    }
                }

                if (!$errors) {
                    $message = 'Your offer has been submitted. '
                        . 'Each item will be reviewed separately. '
                        . 'Submission does not guarantee acceptance or collection.';

                    if ($this->request->is('ajax')) {
                        return $this->response
                            ->withType('application/json')
                            ->withStringBody(json_encode([
                                'success' => true,
                                'message' => $message,
                            ], JSON_THROW_ON_ERROR));
                    }

                    $this->Flash->success($message);

                    return $this->redirect(['action' => 'add']);
                }
            }
            $this->setResponse(
                $this->getResponse()->withStatus(422)
            );

            if (!$values['items']) {
                $values['items'] = [[]];
            }
        }

        $this->set(compact('values', 'errors'));
    }

    /**
     * Extract allowed fields and trim text values.
     */
    private function pick(array $data, array $fields): array
    {
        $result = [];

        foreach ($fields as $field) {
            if (array_key_exists($field, $data)) {
                $result[$field] = is_string($data[$field])
                    ? trim($data[$field])
                    : $data[$field];
            }
        }

        return $result;
    }


    public function index()
    {
        $this->viewBuilder()->setLayout('staff');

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

        $search = trim((string)$this->request->getQuery('search', ''));
        $filter = (string)$this->request->getQuery('filter', 'all');

        $query = $this->fetchTable('DonationOffers')
            ->find()
            ->contain(['Items']);

        // Search by donor name, suburb or offer ID

        if ($search !== '') {

            $conditions = [
                'DonationOffers.donor_name LIKE' => '%' . $search . '%',
                'DonationOffers.pick_up_suburb LIKE' => '%' . $search . '%',
            ];

            // Support both "RH-3" and "3"
            $searchId = preg_replace('/^RH-/i', '', $search);

            if (ctype_digit($searchId)) {
                $conditions['DonationOffers.donation_offer_id'] = (int)$searchId;
            }

            $query->where(['OR' => $conditions]);
        }


        // Filter by individual item statuses
        $statusFilters = [
            'new' => ['Submitted'],
            'review' => ['Under review'],
            'accepted' => ['Accepted - awaiting arrival', 'Available'],
        ];

        if (isset($statusFilters[$filter])) {
            $query
                ->matching('Items', function ($q) use ($statusFilters, $filter) {
                    return $q->where([
                        'Items.status IN' => $statusFilters[$filter],
                    ]);
                })
                ->distinct(['DonationOffers.donation_offer_id']);
        }

        $query->orderBy([
            'DonationOffers.donation_offer_id' => 'ASC',
        ]);

        $donationOffers = $this->paginate($query, [
            'limit' => 10,
        ]);

        $this->set(compact('donationOffers', 'search', 'filter'));
    }


    public function view($id = null)
    {
        $this->viewBuilder()->setLayout('staff');

        $identity = $this->request->getAttribute('identity');

        if (
            $identity === null ||
            $identity->get('role') !== 'Staff' ||
            $identity->get('account_status') !== 'Active'
        ) {
            throw new \Cake\Http\Exception\ForbiddenException();
        }

        $donationOffer = $this->DonationOffers->get(
            $id,
            contain: ['Items']
        );

        $this->set(compact('donationOffer'));
    }


    public function edit($id = null)
    {
        // Only active staff can edit donation offers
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

        // Load the existing donation offer
        $donationOffer = $this->DonationOffers->get($id);

        // Display staff sidebar and navigation
        $this->viewBuilder()->setLayout('staff');

        if ($this->request->is(['patch', 'post', 'put'])) {

            $allowedFields = [
                'donor_name',
                'phone_number',
                'pick_up_suburb',
                'can_deliver',
                'availability',
                'access_notes',
                'collection_arrangement_details',
            ];

            $data = array_intersect_key(
                $this->request->getData(),
                array_flip($allowedFields)
            );

            $donationOffer = $this->DonationOffers->patchEntity(
                $donationOffer,
                $data,
                ['fields' => $allowedFields]
            );

            if ($this->DonationOffers->save($donationOffer)) {
                $this->Flash->success(
                    'Donation offer details updated successfully.'
                );

                return $this->redirect([
                    'action' => 'view',
                    $donationOffer->donation_offer_id
                ]);
            }

            $this->Flash->error(
                'Unable to update donation offer details. Please check the form.'
            );
        }

        $this->set(compact('donationOffer'));
    }

    public function browse()
    {
        $this->viewBuilder()->setLayout('caseworker');
        $query = $this->Items->find()
            // Items with 'Available' status
            ->where([
                'Items.status' => 'Available'
            ])
            // DO NOT show donor contact details
            -> contain(['DonationOffers' => function($q) {
                return $q->select(['DonationOffers.donation_offer_id']);
            }])
            // Order item by category, item name
            ->orderAsc('Items.category');

        $items = $this->paginate($query);
        $this->set(compact('items'));
    }


}
