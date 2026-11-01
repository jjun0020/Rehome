<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query\SelectQuery;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * Items Model
 *
 * @property \App\Model\Table\DonationOffersTable&\Cake\ORM\Association\BelongsTo $DonationOffers
 *
 * @method \App\Model\Entity\Item newEmptyEntity()
 * @method \App\Model\Entity\Item newEntity(array $data, array $options = [])
 * @method array<\App\Model\Entity\Item> newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\Item get(mixed $primaryKey, array|string $finder = 'all', \Psr\SimpleCache\CacheInterface|string|null $cache = null, \Closure|string|null $cacheKey = null, mixed ...$args)
 * @method \App\Model\Entity\Item findOrCreate($search, ?callable $callback = null, array $options = [])
 * @method \App\Model\Entity\Item patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method array<\App\Model\Entity\Item> patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\Item|false save(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method \App\Model\Entity\Item saveOrFail(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method iterable<\App\Model\Entity\Item>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Item>|false saveMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Item>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Item> saveManyOrFail(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Item>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Item>|false deleteMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Item>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Item> deleteManyOrFail(iterable $entities, array $options = [])
 */
class ItemsTable extends Table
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

        $this->setTable('items');
        $this->setDisplayField('category');
        $this->setPrimaryKey('item_id');

        $this->belongsTo('DonationOffers', [
            'foreignKey' => 'donation_offer_id',
            'joinType' => 'INNER',
        ]);

        $this->hasMany('RequestItems', [
            'foreignKey' => 'item_id',
        ]);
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
            ->integer('donation_offer_id')
            ->notEmptyString('donation_offer_id');

        $validator
            ->scalar('category')
            ->requirePresence('category', 'create')
            ->notEmptyString('category');

        $validator
            ->scalar('item_type')
            ->maxLength('item_type', 128)
            ->requirePresence('item_type', 'create')
            ->notEmptyString('item_type');

        $validator
            ->scalar('description')
            ->requirePresence('description', 'create')
            ->notEmptyString('description');

        $validator
            ->scalar('image')
            ->maxLength('image', 255)
            ->requirePresence('image', 'create')
            ->notEmptyFile('image');

        $validator
            ->scalar('condition')
            ->requirePresence('condition', 'create')
            ->notEmptyString('condition');

        $validator
            ->scalar('approximate_dimensions')
            ->maxLength('approximate_dimensions', 128)
            ->requirePresence('approximate_dimensions', 'create')
            ->notEmptyString('approximate_dimensions');

        $validator
            ->scalar('movement_information')
            ->requirePresence('movement_information', 'create')
            ->notEmptyString('movement_information');

        $validator
            ->scalar('concern_notes')
            ->allowEmptyString('concern_notes');

        $validator
            ->scalar('brand')
            ->maxLength('brand', 128)
            ->allowEmptyString('brand');

        $validator
            ->scalar('model')
            ->maxLength('model', 128)
            ->allowEmptyString('model');

        $validator
            ->scalar('working_condition')
            ->allowEmptyString('working_condition');

        $validator
            ->scalar('electrical_safety_notes')
            ->allowEmptyString('electrical_safety_notes');

        $validator
            ->scalar('status')
            ->notEmptyString('status');

        $validator
            ->dateTime('arrival_confirmed_at')
            ->allowEmptyDateTime('arrival_confirmed_at');

        $validator
            ->integer('arrival_confirmed_by')
            ->allowEmptyString('arrival_confirmed_by');

        $validator
            ->scalar('staff_review_notes')
            ->allowEmptyString('staff_review_notes');

        $validator
            ->scalar('rejection_reason')
            ->allowEmptyString('rejection_reason');

        return $validator;
    }

    /**
     * Returns a rules checker object that will be used for validating
     * application integrity.
     *
     * @param \Cake\ORM\RulesChecker $rules The rules object to be modified.
     * @return \Cake\ORM\RulesChecker
     */
    public function buildRules(RulesChecker $rules): RulesChecker
    {
        $rules->add($rules->existsIn(['donation_offer_id'], 'DonationOffers'), ['errorField' => 'donation_offer_id']);

        return $rules;
    }
}
