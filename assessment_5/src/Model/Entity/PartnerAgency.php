<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * PartnerAgency Entity
 *
 * @property int $partner_agency_id
 * @property string $agency_name
 * @property string $business_address
 * @property string $primary_contact_name
 * @property string $phone_number
 * @property string $status
 */
class PartnerAgency extends Entity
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
        'agency_name' => true,
        'business_address' => true,
        'primary_contact_name' => true,
        'phone_number' => true,
        'status' => true,
    ];
}
