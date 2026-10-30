<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Table;

class ItemsTable extends Table
{
    public function initialize(array $config): void
    {
        parent::initialize($config);

        $this->setTable('Items');
        $this->setPrimaryKey('item_id');
        $this->setDisplayField('item_type');

        $this->belongsTo('DonationOffers', [
            'foreignKey' => 'donation_offer_id',
            'bindingKey' => 'donation_offer_id',
            'joinType' => 'INNER',
        ]);
    }
}
