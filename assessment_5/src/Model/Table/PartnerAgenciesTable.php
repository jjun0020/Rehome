<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query\SelectQuery;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * PartnerAgencies Model
 *
 * @method \App\Model\Entity\PartnerAgency newEmptyEntity()
 * @method \App\Model\Entity\PartnerAgency newEntity(array $data, array $options = [])
 * @method array<\App\Model\Entity\PartnerAgency> newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\PartnerAgency get(mixed $primaryKey, array|string $finder = 'all', \Psr\SimpleCache\CacheInterface|string|null $cache = null, \Closure|string|null $cacheKey = null, mixed ...$args)
 * @method \App\Model\Entity\PartnerAgency findOrCreate($search, ?callable $callback = null, array $options = [])
 * @method \App\Model\Entity\PartnerAgency patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method array<\App\Model\Entity\PartnerAgency> patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\PartnerAgency|false save(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method \App\Model\Entity\PartnerAgency saveOrFail(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method iterable<\App\Model\Entity\PartnerAgency>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\PartnerAgency>|false saveMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\PartnerAgency>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\PartnerAgency> saveManyOrFail(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\PartnerAgency>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\PartnerAgency>|false deleteMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\PartnerAgency>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\PartnerAgency> deleteManyOrFail(iterable $entities, array $options = [])
 */
class PartnerAgenciesTable extends Table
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

        $this->setTable('partner_agencies');
        $this->setDisplayField('agency_name');
        $this->setPrimaryKey('partner_agency_id');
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
            ->scalar('agency_name')
            ->maxLength('agency_name', 128)
            ->requirePresence('agency_name', 'create')
            ->notEmptyString('agency_name');

        $validator
            ->scalar('business_address')
            ->maxLength('business_address', 256)
            ->requirePresence('business_address', 'create')
            ->notEmptyString('business_address');

        $validator
            ->scalar('primary_contact_name')
            ->maxLength('primary_contact_name', 128)
            ->requirePresence('primary_contact_name', 'create')
            ->notEmptyString('primary_contact_name');

        $validator
            ->scalar('phone_number')
            ->maxLength('phone_number', 15)
            ->requirePresence('phone_number', 'create')
            ->notEmptyString('phone_number');

        $validator
            ->scalar('status')
            ->notEmptyString('status');

        return $validator;
    }
}
