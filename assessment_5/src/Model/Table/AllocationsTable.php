<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query\SelectQuery;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * Allocations Model
 *
 * @property \App\Model\Table\RequestItemsTable&\Cake\ORM\Association\BelongsTo $RequestItems
 *
 * @method \App\Model\Entity\Allocation newEmptyEntity()
 * @method \App\Model\Entity\Allocation newEntity(array $data, array $options = [])
 * @method array<\App\Model\Entity\Allocation> newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\Allocation get(mixed $primaryKey, array|string $finder = 'all', \Psr\SimpleCache\CacheInterface|string|null $cache = null, \Closure|string|null $cacheKey = null, mixed ...$args)
 * @method \App\Model\Entity\Allocation findOrCreate($search, ?callable $callback = null, array $options = [])
 * @method \App\Model\Entity\Allocation patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method array<\App\Model\Entity\Allocation> patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\Allocation|false save(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method \App\Model\Entity\Allocation saveOrFail(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method iterable<\App\Model\Entity\Allocation>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Allocation>|false saveMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Allocation>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Allocation> saveManyOrFail(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Allocation>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Allocation>|false deleteMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Allocation>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Allocation> deleteManyOrFail(iterable $entities, array $options = [])
 */
class AllocationsTable extends Table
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

        $this->setTable('allocations');
        $this->setDisplayField('status');
        $this->setPrimaryKey('allocation_id');

        $this->belongsTo('RequestItems', [
            'foreignKey' => 'request_item_id',
            'joinType' => 'INNER',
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
            ->integer('request_item_id')
            ->notEmptyString('request_item_id');

        $validator
            ->integer('allocated_by')
            ->requirePresence('allocated_by', 'create')
            ->notEmptyString('allocated_by');

        $validator
            ->dateTime('allocated_at')
            ->notEmptyDateTime('allocated_at');

        $validator
            ->dateTime('pickup_deadline')
            ->allowEmptyDateTime('pickup_deadline');

        $validator
            ->scalar('status')
            ->notEmptyString('status');

        $validator
            ->dateTime('expired_at')
            ->allowEmptyDateTime('expired_at');

        $validator
            ->dateTime('collected_at')
            ->allowEmptyDateTime('collected_at');

        $validator
            ->scalar('fulfilment_notes')
            ->allowEmptyString('fulfilment_notes');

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
        $rules->add($rules->existsIn(['request_item_id'], 'RequestItems'), ['errorField' => 'request_item_id']);

        return $rules;
    }
}
