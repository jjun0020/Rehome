<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * Item Entity
 *
 * @property int $item_id
 * @property int $donation_offer_id
 * @property string $category
 * @property string $item_type
 * @property string $description
 * @property string $image
 * @property string $condition
 * @property string $approximate_dimensions
 * @property string $movement_information
 * @property string|null $concern_notes
 * @property string|null $brand
 * @property string|null $model
 * @property string|null $working_condition
 * @property string|null $electrical_safety_notes
 * @property string $status
 * @property \Cake\I18n\DateTime|null $arrival_confirmed_at
 * @property int|null $arrival_confirmed_by
 * @property string|null $staff_review_notes
 * @property string|null $rejection_reason
 *
 * @property \App\Model\Entity\DonationOffer $donation_offer
 */
class Item extends Entity
{
    /**
     * Fields that can be mass assigned using newEntity() or patchEntity().
     *
     * Note that when '*' is set to true, this allows all unspecified fields to
     * be mass assigned. For security purposes, it is advised to set '*' to false
     * (or remove it), and explicitly make individual fields accessible as needed.
     *
     * @var array<string, bool>
     */
    protected array $_accessible = [
        'donation_offer_id' => true,
        'category' => true,
        'item_type' => true,
        'description' => true,
        'image' => true,
        'condition' => true,
        'approximate_dimensions' => true,
        'movement_information' => true,
        'concern_notes' => true,
        'brand' => true,
        'model' => true,
        'working_condition' => true,
        'electrical_safety_notes' => true,
        'status' => true,
        'arrival_confirmed_at' => true,
        'arrival_confirmed_by' => true,
        'staff_review_notes' => true,
        'rejection_reason' => true,
        'donation_offer' => true,
    ];
}
