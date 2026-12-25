<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * FacilityConditionTags Model
 *
 * @property \App\Model\Table\FacilitiesTable&\Cake\ORM\Association\BelongsTo $Facilities
 * @property \App\Model\Table\ConditionTagsTable&\Cake\ORM\Association\BelongsTo $ConditionTags
 * @method \App\Model\Entity\FacilityConditionTag newEmptyEntity()
 * @method \App\Model\Entity\FacilityConditionTag newEntity(array $data, array $options = [])
 * @method array<\App\Model\Entity\FacilityConditionTag> newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\FacilityConditionTag get(mixed $primaryKey, array|string $finder = 'all', \Psr\SimpleCache\CacheInterface|string|null $cache = null, \Closure|string|null $cacheKey = null, mixed ...$args)
 * @method \App\Model\Entity\FacilityConditionTag findOrCreate($search, ?callable $callback = null, array $options = [])
 * @method \App\Model\Entity\FacilityConditionTag patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method array<\App\Model\Entity\FacilityConditionTag> patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\FacilityConditionTag|false save(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method \App\Model\Entity\FacilityConditionTag saveOrFail(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method iterable<\App\Model\Entity\FacilityConditionTag>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\FacilityConditionTag>|false saveMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\FacilityConditionTag>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\FacilityConditionTag> saveManyOrFail(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\FacilityConditionTag>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\FacilityConditionTag>|false deleteMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\FacilityConditionTag>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\FacilityConditionTag> deleteManyOrFail(iterable $entities, array $options = [])
 * *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class FacilityConditionTagsTable extends Table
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

        $this->setTable('facility_condition_tags');
        $this->setDisplayField('id');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp', [
            'events' => [
                'Model.beforeSave' => [
                    'created' => 'new',
                ],
            ],
        ]);

        $this->belongsTo('Facilities', [
            'foreignKey' => 'facility_id',
            'joinType' => 'INNER',
        ]);
        $this->belongsTo('ConditionTags', [
            'foreignKey' => 'condition_tag_id',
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
            ->notEmptyString('facility_id');

        $validator
            ->integer('condition_tag_id')
            ->notEmptyString('condition_tag_id');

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
        $rules->add($rules->isUnique(['facility_id', 'condition_tag_id']), ['errorField' => 'facility_id', 'message' => __('This combination of facility_id and condition_tag_id already exists')]);
        $rules->add($rules->existsIn(['facility_id'], 'Facilities'), ['errorField' => 'facility_id']);
        $rules->add($rules->existsIn(['condition_tag_id'], 'ConditionTags'), ['errorField' => 'condition_tag_id']);

        return $rules;
    }
}
