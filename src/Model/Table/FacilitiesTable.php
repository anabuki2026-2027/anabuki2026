<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * Facilities Model
 *
 * @property \App\Model\Table\FacilityCategoriesTable&\Cake\ORM\Association\BelongsTo $FacilityCategories
 * @property \App\Model\Table\FacilityAccessibilitiesTable&\Cake\ORM\Association\HasOne $FacilityAccessibilities
 * @property \App\Model\Table\FacilityLocationsTable&\Cake\ORM\Association\HasOne $FacilityLocations
 * @property \App\Model\Table\FacilityPetConditionsTable&\Cake\ORM\Association\HasOne $FacilityPetConditions
 * @property \App\Model\Table\FacilityManagersTable&\Cake\ORM\Association\HasMany $FacilityManagers
 * @property \App\Model\Table\FacilityOpeningHoursTable&\Cake\ORM\Association\HasMany $FacilityOpeningHours
 * @property \App\Model\Table\FacilityPhotosTable&\Cake\ORM\Association\HasMany $FacilityPhotos
 * @property \App\Model\Table\FacilitySpecialHoursTable&\Cake\ORM\Association\HasMany $FacilitySpecialHours
 * @method \App\Model\Entity\Facility newEmptyEntity()
 * @method \App\Model\Entity\Facility newEntity(array $data, array $options = [])
 * @method array<\App\Model\Entity\Facility> newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\Facility get(mixed $primaryKey, array|string $finder = 'all', \Psr\SimpleCache\CacheInterface|string|null $cache = null, \Closure|string|null $cacheKey = null, mixed ...$args)
 * @method \App\Model\Entity\Facility findOrCreate($search, ?callable $callback = null, array $options = [])
 * @method \App\Model\Entity\Facility patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method array<\App\Model\Entity\Facility> patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\Facility|false save(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method \App\Model\Entity\Facility saveOrFail(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method iterable<\App\Model\Entity\Facility>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Facility>|false saveMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Facility>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Facility> saveManyOrFail(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Facility>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Facility>|false deleteMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Facility>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Facility> deleteManyOrFail(iterable $entities, array $options = [])
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class FacilitiesTable extends Table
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

        $this->setTable('facilities');
        $this->setDisplayField('facility_name');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');

        $this->belongsTo('FacilityCategories', [
            'foreignKey' => 'facility_category_id',
            'joinType' => 'INNER',
        ]);
        $this->hasOne('FacilityAccessibilities', [
            'foreignKey' => 'facility_id',
        ]);
        $this->hasOne('FacilityLocations', [
            'foreignKey' => 'facility_id',
        ]);
        $this->hasOne('FacilityPetConditions', [
            'foreignKey' => 'facility_id',
        ]);
        $this->hasMany('ExpertEvaluations', [
            'foreignKey' => 'facility_id',
        ]);
        $this->hasMany('FacilityConditionTags', [
            'foreignKey' => 'facility_id',
        ]);
        $this->hasMany('FacilityDogSizes', [
            'foreignKey' => 'facility_id',
        ]);
        $this->belongsToMany('ConditionTags', [
            'foreignKey' => 'facility_id',
            'targetForeignKey' => 'condition_tag_id',
            'joinTable' => 'facility_condition_tags',
        ]);
        $this->belongsToMany('DogSizes', [
            'foreignKey' => 'facility_id',
            'targetForeignKey' => 'dog_size_id',
            'joinTable' => 'facility_dog_sizes',
        ]);
        $this->hasMany('FacilityManagers', [
            'foreignKey' => 'facility_id',
        ]);
        $this->hasMany('FacilityOpeningHours', [
            'foreignKey' => 'facility_id',
        ]);
        $this->hasMany('FacilityPhotos', [
            'foreignKey' => 'facility_id',
        ]);
        $this->hasMany('FacilitySpecialHours', [
            'foreignKey' => 'facility_id',
        ]);
        $this->hasMany('Favorites', [
            'foreignKey' => 'facility_id',
        ]);
        $this->hasMany('Reviews', [
            'foreignKey' => 'facility_id',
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
            ->scalar('facility_code')
            ->maxLength('facility_code', 50)
            ->requirePresence('facility_code', 'create')
            ->notEmptyString('facility_code')
            ->add('facility_code', 'unique', ['rule' => 'validateUnique', 'provider' => 'table']);

        $validator
            ->scalar('facility_name')
            ->maxLength('facility_name', 40)
            ->requirePresence('facility_name', 'create')
            ->notEmptyString('facility_name');

        $validator
            ->integer('facility_category_id')
            ->notEmptyString('facility_category_id');

        $validator
            ->scalar('description')
            ->maxLength('description', 300)
            ->requirePresence('description', 'create')
            ->notEmptyString('description');

        $validator
            ->scalar('phone_number')
            ->maxLength('phone_number', 20)
            ->allowEmptyString('phone_number');

        $validator
            ->scalar('budget')
            ->maxLength('budget', 40)
            ->allowEmptyString('budget');

        $validator
            ->boolean('is_all_year_open')
            ->notEmptyString('is_all_year_open');

        $validator
            ->scalar('status')
            ->maxLength('status', 20)
            ->notEmptyString('status')
            ->inList('status', ['draft', 'published', 'closed', 'private'], '施設の状態が正しくありません。');

        $validator
            ->date('reopen_date')
            ->allowEmptyDate('reopen_date');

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
        $rules->add($rules->isUnique(['facility_code']), ['errorField' => 'facility_code']);
        $rules->add($rules->existsIn(['facility_category_id'], 'FacilityCategories'), ['errorField' => 'facility_category_id']);

        return $rules;
    }
}
