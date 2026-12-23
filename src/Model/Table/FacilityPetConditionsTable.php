<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * FacilityPetConditions Model
 *
 * @property \App\Model\Table\FacilitiesTable&\Cake\ORM\Association\BelongsTo $Facilities
 * @method \App\Model\Entity\FacilityPetCondition newEmptyEntity()
 * @method \App\Model\Entity\FacilityPetCondition newEntity(array $data, array $options = [])
 * @method array<\App\Model\Entity\FacilityPetCondition> newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\FacilityPetCondition get(mixed $primaryKey, array|string $finder = 'all', \Psr\SimpleCache\CacheInterface|string|null $cache = null, \Closure|string|null $cacheKey = null, mixed ...$args)
 * @method \App\Model\Entity\FacilityPetCondition findOrCreate($search, ?callable $callback = null, array $options = [])
 * @method \App\Model\Entity\FacilityPetCondition patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method array<\App\Model\Entity\FacilityPetCondition> patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\FacilityPetCondition|false save(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method \App\Model\Entity\FacilityPetCondition saveOrFail(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method iterable<\App\Model\Entity\FacilityPetCondition>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\FacilityPetCondition>|false saveMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\FacilityPetCondition>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\FacilityPetCondition> saveManyOrFail(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\FacilityPetCondition>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\FacilityPetCondition>|false deleteMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\FacilityPetCondition>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\FacilityPetCondition> deleteManyOrFail(iterable $entities, array $options = [])
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class FacilityPetConditionsTable extends Table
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

        $this->setTable('facility_pet_conditions');
        $this->setDisplayField('id');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');

        $this->belongsTo('Facilities', [
            'foreignKey' => 'facility_id',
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
            ->notEmptyString('facility_id')
            ->add('facility_id', 'unique', ['rule' => 'validateUnique', 'provider' => 'table']);

        $validator
            ->scalar('available_area')
            ->maxLength('available_area', 50)
            ->allowEmptyString('available_area');

        $validator
            ->scalar('lead_rule')
            ->maxLength('lead_rule', 50)
            ->allowEmptyString('lead_rule');

        $validator
            ->scalar('facility_rules')
            ->maxLength('facility_rules', 300)
            ->allowEmptyString('facility_rules');

        $validator
            ->scalar('notes')
            ->maxLength('notes', 300)
            ->allowEmptyString('notes');

        $validator
            ->scalar('status')
            ->maxLength('status', 20)
            ->notEmptyString('status')
                        ->inList('status', ['supported', 'unsupported', 'conditional', 'unconfirmed'], '同伴条件の状態が正しくありません。');

        $validator
            ->dateTime('last_confirmed')
            ->allowEmptyDateTime('last_confirmed');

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
        $rules->add($rules->isUnique(['facility_id']), ['errorField' => 'facility_id']);
        $rules->add($rules->existsIn(['facility_id'], 'Facilities'), ['errorField' => 'facility_id']);

        return $rules;
    }
}
