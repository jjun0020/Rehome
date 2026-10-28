<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query\SelectQuery;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * DonationOffers Model
 *
 * @method \App\Model\Entity\DonationOffer newEmptyEntity()
 * @method \App\Model\Entity\DonationOffer newEntity(array $data, array $options = [])
 * @method array<\App\Model\Entity\DonationOffer> newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\DonationOffer get(mixed $primaryKey, array|string $finder = 'all', \Psr\SimpleCache\CacheInterface|string|null $cache = null, \Closure|string|null $cacheKey = null, mixed ...$args)
 * @method \App\Model\Entity\DonationOffer findOrCreate($search, ?callable $callback = null, array $options = [])
 * @method \App\Model\Entity\DonationOffer patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method array<\App\Model\Entity\DonationOffer> patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\DonationOffer|false save(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method \App\Model\Entity\DonationOffer saveOrFail(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method iterable<\App\Model\Entity\DonationOffer>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\DonationOffer>|false saveMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\DonationOffer>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\DonationOffer> saveManyOrFail(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\DonationOffer>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\DonationOffer>|false deleteMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\DonationOffer>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\DonationOffer> deleteManyOrFail(iterable $entities, array $options = [])
 */
class DonationOffersTable extends Table
{
    /**
     * Initialize method
     *
     * @param array<string, mixed> $config The configuration for the Table.
     * @return void
     */
    public function initialize(array $config): void
    {
        parent::initialize($config);

        $this->setTable('donation_offers');
        $this->setDisplayField('donor_name');
        $this->setPrimaryKey('donation_offer_id');
    }

    /**
     * Default validation rules.
     *
     * @param \Cake\Validation\Validator $validator Validator instance.
     * @return \Cake\Validation\Validator
     */
    public function validationDefault(Validator $validator): Validator
    {
        $validator
            ->scalar('donor_name')
            ->maxLength('donor_name', 128)
            ->requirePresence('donor_name', 'create')
            ->notEmptyString('donor_name');

        $validator
            ->scalar('phone_number')
            ->maxLength('phone_number', 15)
            ->requirePresence('phone_number', 'create')
            ->notEmptyString('phone_number');

        $validator
            ->scalar('pick_up_suburb')
            ->maxLength('pick_up_suburb', 128)
            ->requirePresence('pick_up_suburb', 'create')
            ->notEmptyString('pick_up_suburb');

        $validator
            ->boolean('can_deliver')
            ->notEmptyString('can_deliver');

        $validator
            ->scalar('availability')
            ->requirePresence('availability', 'create')
            ->notEmptyString('availability');

        $validator
            ->scalar('access_notes')
            ->allowEmptyString('access_notes');

        $validator
            ->scalar('collection_arrangement_details')
            ->allowEmptyString('collection_arrangement_details');

        $validator
            ->dateTime('submission_date')
            ->notEmptyDateTime('submission_date');

        return $validator;
    }
}
