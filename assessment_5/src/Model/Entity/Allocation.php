<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * Allocation Entity
 *
 * @property int $allocation_id
 * @property int $request_item_id
 * @property int $allocated_by
 * @property \Cake\I18n\DateTime $allocated_at
 * @property \Cake\I18n\DateTime|null $pickup_deadline
 * @property string $status
 * @property \Cake\I18n\DateTime|null $expired_at
 * @property \Cake\I18n\DateTime|null $collected_at
 * @property string|null $fulfilment_notes
 *
 * @property \App\Model\Entity\RequestItem $request_item
 */
class Allocation extends Entity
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
        'request_item_id' => true,
        'allocated_by' => true,
        'allocated_at' => true,
        'pickup_deadline' => true,
        'status' => true,
        'expired_at' => true,
        'collected_at' => true,
        'fulfilment_notes' => true,
        'request_item' => true,
    ];
}
