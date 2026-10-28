<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * DonationOffer Entity
 *
 * @property int $donation_offer_id
 * @property string $donor_name
 * @property string $phone_number
 * @property string $pick_up_suburb
 * @property bool $can_deliver
 * @property string $availability
 * @property string|null $access_notes
 * @property string|null $collection_arrangement_details
 * @property \Cake\I18n\DateTime $submission_date
 */
class DonationOffer extends Entity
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
        'donor_name' => true,
        'phone_number' => true,
        'pick_up_suburb' => true,
        'can_deliver' => true,
        'availability' => true,
        'access_notes' => true,
        'collection_arrangement_details' => true,
        'submission_date' => true,
    ];
}
