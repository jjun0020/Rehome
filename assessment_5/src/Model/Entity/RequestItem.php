<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * RequestItem Entity
 *
 * @property int $request_item_id
 * @property int $request_id
 * @property int $item_id
 * @property string $status
 *
 * @property \App\Model\Entity\Request $request
 * @property \App\Model\Entity\Item $item
 */
class RequestItem extends Entity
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
        'request_id' => true,
        'item_id' => true,
        'status' => true,
        'request' => true,
        'item' => true,
    ];
}
