<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query\SelectQuery;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * Requests Model
 *
 * @property \App\Model\Table\UsersTable&\Cake\ORM\Association\BelongsTo $Caseworkers
 * @property \App\Model\Table\PartnerAgenciesTable&\Cake\ORM\Association\BelongsTo $PartnerAgencies
 *
 * @method \App\Model\Entity\Request newEmptyEntity()
 * @method \App\Model\Entity\Request newEntity(array $data, array $options = [])
 * @method array<\App\Model\Entity\Request> newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\Request get(mixed $primaryKey, array|string $finder = 'all', \Psr\SimpleCache\CacheInterface|string|null $cache = null, \Closure|string|null $cacheKey = null, mixed ...$args)
 * @method \App\Model\Entity\Request findOrCreate($search, ?callable $callback = null, array $options = [])
 * @method \App\Model\Entity\Request patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method array<\App\Model\Entity\Request> patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\Request|false save(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method \App\Model\Entity\Request saveOrFail(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method iterable<\App\Model\Entity\Request>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Request>|false saveMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Request>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Request> saveManyOrFail(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Request>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Request>|false deleteMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Request>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Request> deleteManyOrFail(iterable $entities, array $options = [])
 */
class RequestsTable extends Table
{
    // All request statuses, used for staff view.
    public const STATUSES = [
        'Draft' => 'Draft',
        'Submitted' => 'Submitted',
        'Partially allocated' => 'Partially allocated',
        'Ready for pickup' => 'Ready for pickup',
        'Fulfilled' => 'Fulfilled',
        'Cancelled' => 'Cancelled',
        'Closed' => 'Closed',
    ];

    /**
     * Initialize method
     *
     * @param array<string, mixed> $config The configuration for the Table.
     * @return void
     */
    public function initialize(array $config): void
    {
        parent::initialize($config);

        $this->setTable('requests');
        $this->setDisplayField('client_household_suburb');
        $this->setPrimaryKey('request_id');

        $this->belongsTo('Caseworkers', [
            'foreignKey' => 'caseworker_id',
            'className' => 'Users',
            'joinType' => 'INNER',
        ]);
        $this->belongsTo('PartnerAgencies', [
            'foreignKey' => 'partner_agency_id',
            'joinType' => 'INNER',
        ]);
        $this->hasMany('RequestItems', [
            'foreignKey' => 'request_id',
            'dependent' => false,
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
            ->integer('caseworker_id')
            ->notEmptyString('caseworker_id');

        $validator
            ->integer('partner_agency_id')
            ->notEmptyString('partner_agency_id');


        $validator
            ->scalar('client_household_suburb')
            ->maxLength('client_household_suburb', 128)
            ->requirePresence(
                'client_household_suburb',
                'create',
                'This field cannot be empty.'
            )
            ->notEmptyString(
                'client_household_suburb',
                'This field cannot be empty.'
            );

        $validator
            ->scalar('priority')
            ->inList(
                'priority',
                ['Low', 'Normal', 'High'],
                'Please select a valid priority.'
            )
            ->requirePresence(
                'priority',
                'create',
                'This field cannot be empty.'
            )
            ->notEmptyString(
                'priority',
                'This field cannot be empty.'
            );

        $validator
            ->scalar('relevant_circumstances')
            ->requirePresence(
                'relevant_circumstances',
                'create',
                'This field cannot be empty.'
            )
            ->notEmptyString(
                'relevant_circumstances',
                'This field cannot be empty.'
            );


        $validator
            ->inList('status', array_keys(self::STATUSES), 'Invalid request status.');

        $validator
            ->scalar('staff_decision_notes')
            ->allowEmptyString('staff_decision_notes');

        $validator
            ->scalar('decline_or_closure_reason')
            ->allowEmptyString('decline_or_closure_reason');

        $validator
            ->dateTime('submitted_at')
            ->allowEmptyDateTime('submitted_at');

        $validator
            ->scalar('transport_constraints')
            ->requirePresence(
                'transport_constraints',
                'create',
                'This field cannot be empty.'
            )
            ->notEmptyString(
                'transport_constraints',
                'This field cannot be empty.'
            );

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
        $rules->add($rules->existsIn(['caseworker_id'], 'Caseworkers'), ['errorField' => 'caseworker_id']);
        $rules->add($rules->existsIn(['partner_agency_id'], 'PartnerAgencies'), ['errorField' => 'partner_agency_id']);

        return $rules;
    }
}
