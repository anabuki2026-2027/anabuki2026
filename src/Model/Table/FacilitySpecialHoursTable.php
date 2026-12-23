<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query\SelectQuery;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * FacilitySpecialHours Model
 *
 * @property \App\Model\Table\FacilitiesTable&\Cake\ORM\Association\BelongsTo $Facilities
 *
 * @method \App\Model\Entity\FacilitySpecialHour newEmptyEntity()
 * @method \App\Model\Entity\FacilitySpecialHour newEntity(array $data, array $options = [])
 * @method array<\App\Model\Entity\FacilitySpecialHour> newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\FacilitySpecialHour get(mixed $primaryKey, array|string $finder = 'all', \Psr\SimpleCache\CacheInterface|string|null $cache = null, \Closure|string|null $cacheKey = null, mixed ...$args)
 * @method \App\Model\Entity\FacilitySpecialHour findOrCreate($search, ?callable $callback = null, array $options = [])
 * @method \App\Model\Entity\FacilitySpecialHour patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method array<\App\Model\Entity\FacilitySpecialHour> patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\FacilitySpecialHour|false save(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method \App\Model\Entity\FacilitySpecialHour saveOrFail(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method iterable<\App\Model\Entity\FacilitySpecialHour>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\FacilitySpecialHour>|false saveMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\FacilitySpecialHour>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\FacilitySpecialHour> saveManyOrFail(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\FacilitySpecialHour>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\FacilitySpecialHour>|false deleteMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\FacilitySpecialHour>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\FacilitySpecialHour> deleteManyOrFail(iterable $entities, array $options = [])
 *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class FacilitySpecialHoursTable extends Table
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

        $this->setTable('facility_special_hours');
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
            ->notEmptyString('facility_id');

        $validator
            ->date('target_date')
            ->requirePresence('target_date', 'create')
            ->notEmptyDate('target_date');

        $validator
            ->time('open_time')
            ->allowEmptyTime('open_time');

        $validator
            ->time('close_time')
            ->allowEmptyTime('close_time');

        $validator
            ->boolean('is_closed')
            ->notEmptyString('is_closed');

        $validator
            ->scalar('note')
            ->maxLength('note', 255)
            ->allowEmptyString('note');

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
        $rules->add($rules->existsIn(['facility_id'], 'Facilities'), ['errorField' => 'facility_id']);

        return $rules;
    }
}
