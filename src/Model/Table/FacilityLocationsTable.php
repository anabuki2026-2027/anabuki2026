<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query\SelectQuery;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * FacilityLocations Model
 *
 * @property \App\Model\Table\FacilitiesTable&\Cake\ORM\Association\BelongsTo $Facilities
 * @property \App\Model\Table\RegionsTable&\Cake\ORM\Association\BelongsTo $Regions
 *
 * @method \App\Model\Entity\FacilityLocation newEmptyEntity()
 * @method \App\Model\Entity\FacilityLocation newEntity(array $data, array $options = [])
 * @method array<\App\Model\Entity\FacilityLocation> newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\FacilityLocation get(mixed $primaryKey, array|string $finder = 'all', \Psr\SimpleCache\CacheInterface|string|null $cache = null, \Closure|string|null $cacheKey = null, mixed ...$args)
 * @method \App\Model\Entity\FacilityLocation findOrCreate($search, ?callable $callback = null, array $options = [])
 * @method \App\Model\Entity\FacilityLocation patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method array<\App\Model\Entity\FacilityLocation> patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\FacilityLocation|false save(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method \App\Model\Entity\FacilityLocation saveOrFail(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method iterable<\App\Model\Entity\FacilityLocation>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\FacilityLocation>|false saveMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\FacilityLocation>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\FacilityLocation> saveManyOrFail(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\FacilityLocation>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\FacilityLocation>|false deleteMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\FacilityLocation>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\FacilityLocation> deleteManyOrFail(iterable $entities, array $options = [])
 *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class FacilityLocationsTable extends Table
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

        $this->setTable('facility_locations');
        $this->setDisplayField('id');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');

        $this->belongsTo('Facilities', [
            'foreignKey' => 'facility_id',
            'joinType' => 'INNER',
        ]);
        $this->belongsTo('Regions', [
            'foreignKey' => 'region_id',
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
            ->integer('region_id')
            ->allowEmptyString('region_id');

        $validator
            ->scalar('prefecture')
            ->maxLength('prefecture', 10)
            ->requirePresence('prefecture', 'create')
            ->notEmptyString('prefecture');

        $validator
            ->scalar('city')
            ->maxLength('city', 50)
            ->requirePresence('city', 'create')
            ->notEmptyString('city');

        $validator
            ->scalar('address_detail')
            ->maxLength('address_detail', 100)
            ->allowEmptyString('address_detail');

        $validator
            ->scalar('station_name')
            ->maxLength('station_name', 50)
            ->allowEmptyString('station_name');

        $validator
            ->allowEmptyString('walk_minutes');

        $validator
            ->scalar('access_text')
            ->maxLength('access_text', 200)
            ->allowEmptyString('access_text');

        $validator
            ->decimal('latitude')
            ->allowEmptyString('latitude');

        $validator
            ->decimal('longitude')
            ->allowEmptyString('longitude');

        $validator
            ->boolean('is_coordinates_missing')
            ->notEmptyString('is_coordinates_missing');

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
        $rules->add($rules->existsIn(['region_id'], 'Regions'), ['errorField' => 'region_id']);

        return $rules;
    }
}
