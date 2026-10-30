<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Table;
use Cake\Validation\Validator;
use Psr\Http\Message\UploadedFileInterface;

class DonationOffersTable extends Table
{
    public const MAX_ITEMS = 5;

    public const MAX_PHOTO_BYTES = 10 * 1024 * 1024;

    public const OFFER_FIELDS = [
        'donor_name',
        'phone_number',
        'pick_up_suburb',
        'can_deliver',
        'availability',
        'access_notes',
        'collection_arrangement_details',
    ];

    public const ITEM_FIELDS = [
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

    public function initialize(array $config): void
    {
        parent::initialize($config);

        $this->setTable('Donation_offers');
        $this->setPrimaryKey('donation_offer_id');
        $this->setDisplayField('donor_name');

        $this->hasMany('Items', [
            'foreignKey' => 'donation_offer_id',
            'bindingKey' => 'donation_offer_id',
        ]);
    }

    /**
     * Validate the complete public offer and every item.
     *
     * Returns an empty array when everything is valid.
     */
    public function validateDonationOffer(array $data): array
    {
        $validator = new Validator();

        $requiredFields = [
            'donor_name' => 128,
            'phone_number' => 15,
            'pick_up_suburb' => 128,
            'availability' => 5000,
        ];

        foreach ($requiredFields as $field => $length) {
            $validator
                ->scalar($field)
                ->requirePresence($field)
                ->notEmptyString($field, 'Please complete this field.')
                ->maxLength($field, $length);
        }

        $validator->add('phone_number', 'phone', [
            'rule' => function ($value): bool {
                if (!is_string($value)) {
                    return false;
                }

                $validCharacters =
                    preg_match('/^\+?[0-9 ()-]+$/D', $value) === 1;

                $digits = preg_replace('/\D/', '', $value);

                return $validCharacters && strlen($digits) >= 8;
            },
            'message' =>
                'Enter a phone number with at least 8 digits '
                . '(maximum 15 characters).',
        ]);

        $validator
            ->boolean('can_deliver')
            ->requirePresence('can_deliver')
            ->notEmptyString(
                'can_deliver',
                'Please select a delivery option.'
            );

        foreach (
            ['access_notes', 'collection_arrangement_details'] as $field
        ) {
            $validator
                ->scalar($field)
                ->allowEmptyString($field)
                ->maxLength($field, 5000);
        }

        $validator
            ->requirePresence('acknowledge')
            ->notEmptyString(
                'acknowledge',
                'Please confirm you understand the review process.'
            )
            ->add('acknowledge', 'confirmed', [
                'rule' => fn ($value): bool =>
                in_array($value, ['1', 1, true], true),
                'message' =>
                    'Please confirm you understand the review process.',
            ]);

        $errors = $validator->validate($data);

        $rows = $data['items'] ?? null;

        if (
            !is_array($rows)
            || count($rows) < 1
            || count($rows) > self::MAX_ITEMS
        ) {
            $errors['items']['count'] =
                'Please include between 1 and 5 items.';

            return $errors;
        }

        if (!array_is_list($rows)) {
            $errors['items']['count'] =
                'The item list is invalid. Please reload the form.';

            return $errors;
        }

        foreach ($rows as $index => $row) {
            if (!is_array($row)) {
                $errors['items'][$index]['item_type']['invalid'] =
                    'Invalid item details.';

                continue;
            }

            $itemValidator = new Validator();

            $requiredItemFields = [
                'item_type' => 128,
                'description' => 5000,
                'approximate_dimensions' => 128,
                'movement_information' => 5000,
            ];

            foreach ($requiredItemFields as $field => $length) {
                $itemValidator
                    ->scalar($field)
                    ->requirePresence($field)
                    ->notEmptyString(
                        $field,
                        'Please complete this field.'
                    )
                    ->maxLength($field, $length);
            }

            $itemValidator
                ->scalar('category')
                ->requirePresence('category')
                ->notEmptyString('category')
                ->inList('category', [
                    'Furniture',
                    'Appliance',
                ]);

            $itemValidator
                ->scalar('condition')
                ->requirePresence('condition')
                ->notEmptyString('condition')
                ->inList('condition', [
                    'New',
                    'Good',
                    'Fair - minor wear',
                    'Poor',
                ]);

            $optionalItemFields = [
                'brand' => 128,
                'model' => 128,
                'concern_notes' => 5000,
                'working_condition' => 5000,
                'electrical_safety_notes' => 5000,
            ];

            foreach ($optionalItemFields as $field => $length) {
                $itemValidator
                    ->scalar($field)
                    ->allowEmptyString($field)
                    ->maxLength($field, $length);
            }

            $itemErrors = $itemValidator->validate($row);

            if ($this->photoType($row['photo'] ?? null) === null) {
                $itemErrors['photo']['image'] =
                    'Choose a valid JPG or PNG photo, up to 10 MB.';
            }

            if ($itemErrors) {
                $errors['items'][$index] = $itemErrors;
            }
        }

        return $errors;
    }

    /**
     * Check the actual uploaded image bytes.
     *
     * Returns jpg/png for a valid photo, otherwise null.
     */
    public function photoType(mixed $photo): ?string
    {
        if (!$photo instanceof UploadedFileInterface) {
            return null;
        }

        if (
            $photo->getError() !== UPLOAD_ERR_OK
            || !$photo->getSize()
            || $photo->getSize() > self::MAX_PHOTO_BYTES
        ) {
            return null;
        }

        try {
            $stream = $photo->getStream();

            $stream->rewind();
            $bytes = $stream->getContents();
            $stream->rewind();

            if (strlen($bytes) > self::MAX_PHOTO_BYTES) {
                return null;
            }

            $imageInfo = @getimagesizefromstring($bytes);

            $mimeType = (new \finfo(FILEINFO_MIME_TYPE))
                ->buffer($bytes);

            if (
                !$imageInfo
                || $imageInfo[0] < 1
                || $imageInfo[1] < 1
                || $imageInfo[0] * $imageInfo[1] > 40000000
            ) {
                return null;
            }

            if (
                $mimeType === 'image/jpeg'
                && $imageInfo[2] === IMAGETYPE_JPEG
            ) {
                return 'jpg';
            }

            if (
                $mimeType === 'image/png'
                && $imageInfo[2] === IMAGETYPE_PNG
            ) {
                return 'png';
            }

            return null;
        } catch (\Throwable) {
            return null;
        }
    }
}
