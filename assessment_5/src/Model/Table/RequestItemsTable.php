<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query\SelectQuery;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * RequestItems Model
 *
 * @property \App\Model\Table\RequestsTable&\Cake\ORM\Association\BelongsTo $Requests
 * @property \App\Model\Table\ItemsTable&\Cake\ORM\Association\BelongsTo $Items
 *
 * @method \App\Model\Entity\RequestItem newEmptyEntity()
 * @method \App\Model\Entity\RequestItem newEntity(array $data, array $options = [])
 * @method array<\App\Model\Entity\RequestItem> newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\RequestItem get(mixed $primaryKey, array|string $finder = 'all', \Psr\SimpleCache\CacheInterface|string|null $cache = null, \Closure|string|null $cacheKey = null, mixed ...$args)
 * @method \App\Model\Entity\RequestItem findOrCreate($search, ?callable $callback = null, array $options = [])
 * @method \App\Model\Entity\RequestItem patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method array<\App\Model\Entity\RequestItem> patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\RequestItem|false save(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method \App\Model\Entity\RequestItem saveOrFail(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method iterable<\App\Model\Entity\RequestItem>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\RequestItem>|false saveMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\RequestItem>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\RequestItem> saveManyOrFail(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\RequestItem>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\RequestItem>|false deleteMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\RequestItem>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\RequestItem> deleteManyOrFail(iterable $entities, array $options = [])
 */
class RequestItemsTable extends Table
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

        $this->setTable('request_items');
        $this->setDisplayField('status');
        $this->setPrimaryKey('request_item_id');

        $this->belongsTo('Requests', [
            'foreignKey' => 'request_id',
            'joinType' => 'INNER',
        ]);
        $this->belongsTo('Items', [
            'foreignKey' => 'item_id',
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
            ->integer('request_id')
            ->notEmptyString('request_id');

        $validator
            ->integer('item_id')
            ->notEmptyString('item_id');

        $validator
            ->scalar('status')
            ->notEmptyString('status');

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
        $rules->add($rules->isUnique(['request_id', 'item_id']), ['errorField' => 'request_id', 'message' => __('This combination of request_id and item_id already exists')]);
        $rules->add($rules->existsIn(['request_id'], 'Requests'), ['errorField' => 'request_id']);
        $rules->add($rules->existsIn(['item_id'], 'Items'), ['errorField' => 'item_id']);

        return $rules;
    }
}
