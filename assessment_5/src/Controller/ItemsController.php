<?php
declare(strict_types=1);

namespace App\Controller;

/**
 * Items Controller
 *
 * @property \App\Model\Table\ItemsTable $Items
 */
class ItemsController extends AppController
{
    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */

    public function index()
    {
        $this->viewBuilder()->setLayout('staff');

        // Inventory statuses shown in the staff portal
        $statusOptions = [
            'Available' => 'Available',
            'Allocated' => 'Allocated',
            'Collected' => 'Collected',
            'Unavailable' => 'Unavailable',
        ];

        // Get filters from URL
        $status = (string)$this->request->getQuery('status', '');
        $itemType = (string)$this->request->getQuery('item_type', '');
        $condition = (string)$this->request->getQuery('condition', '');
        $category = (string)$this->request->getQuery('category', '');
        $search = trim((string)$this->request->getQuery('search', ''));

        // Base inventory query
        $query = $this->Items->find()
            ->contain(['DonationOffers'])
            ->where([
                'Items.status IN' => array_keys($statusOptions),
            ])
            ->orderBy([
                'Items.item_id' => 'ASC',
            ]);

        // Filter by status
        if ($status !== '' && array_key_exists($status, $statusOptions)) {
            $query->where([
                'Items.status' => $status,
            ]);
        }

        // Filter by item type
        if ($itemType !== '') {
            $query->where([
                'Items.item_type' => $itemType,
            ]);
        }

        // Filter by condition
        if ($condition !== '') {
            $query->where([
                'Items.condition' => $condition,
            ]);
        }

        // Filter by category
        if ($category !== '') {
            $query->where([
                'Items.category' => $category,
            ]);
        }

        // Search inventory
        if ($search !== '') {

            $searchConditions = [
                'Items.description LIKE' => '%' . $search . '%',
                'Items.item_type LIKE' => '%' . $search . '%',
                'Items.brand LIKE' => '%' . $search . '%',
                'Items.model LIKE' => '%' . $search . '%',
            ];

            // Support item ID searches:
            // 12, RH-12, RH-0012
            $itemId = preg_replace('/^RH-0*/i', '', $search);

            if ($itemId !== '' && ctype_digit($itemId)) {
                $searchConditions['Items.item_id'] = (int)$itemId;
            }

            $query->where([
                'OR' => $searchConditions,
            ]);
        }

        // Values for optional dropdown filters
        $itemTypes = $this->distinctValues('item_type');
        $conditions = $this->distinctValues('condition');
        $categories = $this->distinctValues('category');

        // Paginate filtered results
        $items = $this->paginate($query);

        // Pass variables to the view
        $this->set(compact(
            'items',
            'status',
            'itemType',
            'condition',
            'category',
            'search',
            'statusOptions',
            'itemTypes',
            'conditions',
            'categories'
        ));
    }


    /**
     * Distinct non-empty values for one column, restricted to the statuses
     * this page shows, so the dropdowns never offer an empty result.
     */
    protected function distinctValues(string $column): array
    {
        $allowed = ['status', 'item_type', 'condition', 'category'];

        if (!in_array($column, $allowed, true)) {
            throw new \InvalidArgumentException(
                sprintf('Cannot build a filter list for "%s".', $column)
            );
        }

        return $this->Items->find()
            ->select(["Items.$column"])
            ->where([
                'Items.status IN' => [
                    'Available',
                    'Allocated',
                    'Collected',
                    'Unavailable',
                ],
                "Items.$column IS NOT" => null,
                "Items.$column !=" => '',
            ])
            ->distinct()
            ->orderBy(["Items.$column" => 'ASC'])
            ->all()
            ->extract($column)
            ->toList();
    }

    /**
     * View method
     *
     * @param string|null $id Item id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */

    public function view($id = null)
    {
        $this->viewBuilder()->setLayout('staff');

        $item = $this->Items->get($id, contain: ['DonationOffers']);

        $requestItems = $this->fetchTable('RequestItems')
            ->find()
            ->contain([
                'Requests' => [
                    'Caseworkers',
                    'PartnerAgencies',
                ],
            ])
            ->where(['RequestItems.item_id' => $item->item_id])
            ->orderBy(['RequestItems.request_item_id' => 'DESC'])
            ->all();

        // Retrieve allocation history through request items.
        $allocations = $this->fetchTable('Allocations')
            ->find()
            ->matching('RequestItems', function ($q) use ($item) {
                return $q->where([
                    'RequestItems.item_id' => $item->item_id,
                ]);
            })
            ->contain([
                'RequestItems' => [
                    'Requests' => [
                        'Caseworkers',
                        'PartnerAgencies',
                    ],
                ],
            ])
            ->orderBy(['Allocations.allocated_at' => 'DESC'])
            ->all();

        // Find the current active allocation.
        $currentAllocation = null;

        foreach ($allocations as $allocation) {
            if ($allocation->status === 'Allocated') {
                $currentAllocation = $allocation;
                break;
            }
        }

        // Retrieve staff names.
        $staffIds = [];

        if ($item->arrival_confirmed_by !== null) {
            $staffIds[] = $item->arrival_confirmed_by;
        }

        foreach ($allocations as $allocation) {
            if ($allocation->allocated_by !== null) {
                $staffIds[] = $allocation->allocated_by;
            }
        }

        $staffNames = [];

        if (!empty($staffIds)) {
            $users = $this->fetchTable('Users')
                ->find()
                ->where(['Users.user_id IN' => array_unique($staffIds)])
                ->all();

            foreach ($users as $user) {
                $staffNames[$user->user_id] = trim(
                    $user->first_name . ' ' . $user->last_name
                );
            }
        }

        $this->set(compact(
            'item',
            'requestItems',
            'allocations',
            'currentAllocation',
            'staffNames'
        ));
    }


    /**
     * Add method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $item = $this->Items->newEmptyEntity();
        if ($this->request->is('post')) {
            $item = $this->Items->patchEntity($item, $this->request->getData());
            if ($this->Items->save($item)) {
                $this->Flash->success(__('The item has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The item could not be saved. Please, try again.'));
        }
        $donationOffers = $this->Items->DonationOffers->find('list', limit: 200)->all();
        $this->set(compact('item', 'donationOffers'));
    }

    /**
     * Edit method
     *
     * @param string|null $id Item id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */


    public function edit($id = null)
    {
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

        $item = $this->Items->get($id);
        $this->viewBuilder()->setLayout('staff');

        if ($this->request->is(['patch', 'post', 'put'])) {
            $allowedFields = [
                'category',
                'item_type',
                'description',
                'condition',
                'approximate_dimensions',
                'movement_information',
                'concern_notes',
                'brand',
                'model',
                'working_condition',
                'electrical_safety_notes',
            ];

            $data = array_intersect_key(
                $this->request->getData(),
                array_flip($allowedFields)
            );

            $upload = $this->request->getData('replacement_image');
            $newFilePath = null;
            $oldImage = $item->image;

            if (
                $upload instanceof \Psr\Http\Message\UploadedFileInterface &&
                $upload->getError() !== UPLOAD_ERR_NO_FILE
            ) {
                if ($upload->getError() !== UPLOAD_ERR_OK) {
                    $this->Flash->error(
                        'The image upload failed. The original image has been kept.'
                    );
                    $this->set(compact('item'));
                    return;
                }

                if ($upload->getSize() > 5 * 1024 * 1024) {
                    $this->Flash->error(
                        'The image must be 5 MB or smaller.'
                    );
                    $this->set(compact('item'));
                    return;
                }

                // Verify the actual file contents, not just its extension
                $stream = $upload->getStream();
                $stream->rewind();
                $header = $stream->read(32);
                $stream->rewind();

                $finfo = new \finfo(FILEINFO_MIME_TYPE);
                $mime = $finfo->buffer($header);

                $extensions = [
                    'image/jpeg' => 'jpg',
                    'image/png' => 'png',
                    'image/webp' => 'webp',
                ];

                if (!isset($extensions[$mime])) {
                    $this->Flash->error(
                        'Please upload a valid JPG, PNG or WebP image.'
                    );
                    $this->set(compact('item'));
                    return;
                }

                $directory = ROOT . DS . 'storage' . DS . 'donation-images';

                if (!is_dir($directory) && !mkdir($directory, 0750, true)) {
                    throw new \RuntimeException(
                        'Unable to create the image storage directory.'
                    );
                }

                $filename = bin2hex(random_bytes(16)) . '.' . $extensions[$mime];
                $newFilePath = $directory . DS . $filename;

                try {
                    $upload->moveTo($newFilePath);
                } catch (\Throwable $e) {
                    $this->Flash->error(
                        'Unable to store the replacement image. The original has been kept.'
                    );
                    $this->set(compact('item'));
                    return;
                }

                $data['image'] = 'donation-images/' . $filename;
            }

            $fieldsToPatch = $allowedFields;

            if ($newFilePath !== null) {
                $fieldsToPatch[] = 'image';
            }

            $item = $this->Items->patchEntity($item, $data, [
                'fields' => $fieldsToPatch
            ]);

            if ($this->Items->save($item)) {
                // Delete the previous image only after a successful save.
                if ($newFilePath !== null && !empty($oldImage)) {
                    $oldFilename = basename(str_replace('\\', '/', $oldImage));
                    $oldDirectory = ROOT . DS . 'storage' . DS . 'donation-images';
                    $oldPath = $oldDirectory . DS . $oldFilename;

                    // Only delete files belonging to our managed image directory.
                    if (
                        str_starts_with($oldImage, 'donation-images/') &&
                        is_file($oldPath) &&
                        $oldPath !== $newFilePath
                    ) {
                        // Preserve images that are still referenced by another item.
                        $otherReferences = $this->Items->find()
                            ->where([
                                'image' => $oldImage,
                                'item_id !=' => $item->item_id
                            ])
                            ->count();

                        if ($otherReferences === 0) {
                            @unlink($oldPath);
                        }
                    }
                }

                $this->Flash->success(
                    'Item details updated successfully.'
                );

                return $this->redirect([
                    'action' => 'view',
                    $item->item_id
                ]);
            }

            // Roll back the new file if the database save fails.
            if ($newFilePath !== null && is_file($newFilePath)) {
                @unlink($newFilePath);
            }

            // Restore the original image reference in the displayed entity.
            $item->image = $oldImage;

            $this->Flash->error(
                'The item could not be updated. The original image has been kept.'
            );
        }

        $this->set(compact('item'));
    }



    /**
     * Delete method
     *
     * @param string|null $id Item id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $item = $this->Items->get($id);
        if ($this->Items->delete($item)) {
            $this->Flash->success(__('The item has been deleted.'));
        } else {
            $this->Flash->error(__('The item could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }



    public function image($id = null)
    {
        $this->request->allowMethod(['get']);

        // Check the logged-in user
        $identity = $this->request->getAttribute('identity');

        if (
            $identity === null ||
            !in_array(
                $identity->get('role'),
                ['Staff', 'Caseworker'],
                true
            ) ||
            $identity->get('account_status') !== 'Active'
        ) {
            throw new \Cake\Http\Exception\ForbiddenException(
                'You do not have permission to view this image.'
            );
        }

        // Retrieve the item
        $item = $this->Items->get($id);

        // Caseworkers may only see images of available items
        if (
            $identity->get('role') === 'Caseworker' &&
            $item->status !== 'Available'
        ) {
            throw new \Cake\Http\Exception\NotFoundException(
                'Image not available.'
            );
        }

        // Check whether the item has an image
        if (empty($item->image)) {
            throw new \Cake\Http\Exception\NotFoundException(
                'Image not found.'
            );
        }

        // Normalise the stored image path
        $storedPath = str_replace(
            '\\',
            '/',
            (string)$item->image
        );

        // Determine the correct storage location
        if (preg_match(
            '~^donation-images/([a-zA-Z0-9._-]+)$~',
            $storedPath,
            $matches
        )) {

            // Images stored outside webroot
            $path = ROOT . DS . 'storage' . DS .
                'donation-images' . DS . $matches[1];

        } elseif (preg_match(
            '~^uploads/items/([a-zA-Z0-9._-]+)$~',
            $storedPath,
            $matches
        )) {

            // Legacy images stored inside webroot
            $path = WWW_ROOT . 'uploads' . DS .
                'items' . DS . $matches[1];

        } else {

            throw new \Cake\Http\Exception\NotFoundException(
                'Unknown image location.'
            );
        }

        // Verify that the file exists in the expected directory
        $base = realpath(dirname($path));
        $realPath = realpath($path);

        if (
            $base === false ||
            $realPath === false ||
            dirname($realPath) !== $base ||
            !is_file($realPath)
        ) {
            throw new \Cake\Http\Exception\NotFoundException(
                'Image file does not exist.'
            );
        }

        // Detect the actual image format
        $mime = (new \finfo(FILEINFO_MIME_TYPE))
            ->file($realPath);

        // Only allow supported image formats
        if (!in_array($mime, [
            'image/jpeg',
            'image/png',
            'image/webp',
        ], true)) {

            throw new \Cake\Http\Exception\NotFoundException(
                'Unsupported image format.'
            );
        }

        // Return the image to the browser
        return $this->response
            ->withType($mime)
            ->withHeader(
                'X-Content-Type-Options',
                'nosniff'
            )
            ->withHeader(
                'Cache-Control',
                'private, no-store'
            )
            ->withHeader(
                'Content-Disposition',
                'inline'
            )
            ->withFile($realPath);
    }



    public function startReview($id = null)
    {
        $this->request->allowMethod(['post']);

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

        $item = $this->Items->get($id);

        if ($item->status !== 'Submitted') {
            $this->Flash->error(
                'Only submitted items can be moved to Under review.'
            );

            return $this->redirect(['action' => 'view', $id]);
        }

        $item->status = 'Under review';

        if ($this->Items->save($item)) {
            $this->Flash->success(
                'Review started. You can now accept or reject this item.'
            );
        } else {
            $this->Flash->error(
                'Unable to start the review. Please try again.'
            );
        }

        return $this->redirect(['action' => 'view', $id]);
    }



    public function review($id = null)
    {
        $this->request->allowMethod(['post']);

        // Only active staff can review items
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

        $item = $this->Items->get($id);

        // Only items Under review can be accepted or rejected
        if ($item->status !== 'Under review') {
            $this->Flash->error(
                'Please start the review before accepting or rejecting this item.'
            );

            return $this->redirect(['action' => 'view', $id]);
        }

        $decision = (string)$this->request->getData('decision');
        $notes = trim((string)$this->request->getData('staff_review_notes'));
        $reason = trim((string)$this->request->getData('rejection_reason'));

        if (!in_array($decision, ['accept', 'reject'], true)) {
            $this->Flash->error('Please choose Accept or Reject.');

            return $this->redirect(['action' => 'view', $id]);
        }

        if (mb_strlen($notes) > 2000 || mb_strlen($reason) > 2000) {
            $this->Flash->error(
                'Review notes must be 2000 characters or fewer.'
            );

            return $this->redirect(['action' => 'view', $id]);
        }

        // Staff review notes are required
        if ($notes === '') {
            return $this->redirect([
                'action' => 'view',
                $id,
                '?' => ['error' => 'notes'],
                '#' => 'review-this-item'
            ]);
        }

        // Update only this individual item
        $item->status = $decision === 'accept'
            ? 'Accepted - awaiting arrival'
            : 'Rejected';

        $item->staff_review_notes = $notes;
        $item->rejection_reason = $decision === 'reject' && $reason !== ''
            ? $reason
            : null;

        if ($this->Items->save($item)) {
            $this->Flash->success(
                $decision === 'accept'
                    ? 'Item accepted successfully.'
                    : 'Item rejected successfully.'
            );
        } else {
            $this->Flash->error(
                'Unable to save the review. Please try again.'
            );
        }

        return $this->redirect(['action' => 'view', $id]);
    }

    /**
     * Confirm that an accepted item has physically arrived.
     */
    public function confirmArrival($id = null)
    {
        // Arrival confirmation must use POST
        $this->request->allowMethod(['post']);

        // Only active staff can confirm arrival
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

        // Load the existing item record
        $item = $this->Items->get($id);

        // Only accepted items can be confirmed
        if ($item->status !== 'Accepted - awaiting arrival') {
            $this->Flash->error(
                'Only accepted items awaiting arrival can be confirmed.'
            );

            return $this->redirect(['action' => 'view', $id]);
        }

        // Get the currently logged-in staff member's ID
        $staffId = $identity->get('user_id');

        if ($staffId === null) {
            throw new \Cake\Http\Exception\ForbiddenException(
                'Unable to identify the staff member.'
            );
        }

        // Update the SAME item record
        $item->status = 'Available';
        $item->arrival_confirmed_at = \Cake\I18n\DateTime::now();
        $item->arrival_confirmed_by = $staffId;

        if ($this->Items->save($item)) {
            $this->Flash->success(
                'The item has arrived at ReHome and is now available in inventory.'
            );
        } else {
            $this->Flash->error(
                'Unable to confirm arrival. Please try again.'
            );
        }

        return $this->redirect(['action' => 'view', $id]);
    }

}
