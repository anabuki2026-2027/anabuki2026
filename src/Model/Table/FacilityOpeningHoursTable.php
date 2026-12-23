<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * FacilityOpeningHours Model
 *
 * @property \App\Model\Table\FacilitiesTable&\Cake\ORM\Association\BelongsTo $Facilities
 * @method \App\Model\Entity\FacilityOpeningHour newEmptyEntity()
 * @method \App\Model\Entity\FacilityOpeningHour newEntity(array $data, array $options = [])
 * @method array<\App\Model\Entity\FacilityOpeningHour> newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\FacilityOpeningHour get(mixed $primaryKey, array|string $finder = 'all', \Psr\SimpleCache\CacheInterface|string|null $cache = null, \Closure|string|null $cacheKey = null, mixed ...$args)
 * @method \App\Model\Entity\FacilityOpeningHour findOrCreate($search, ?callable $callback = null, array $options = [])
 * @method \App\Model\Entity\FacilityOpeningHour patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method array<\App\Model\Entity\FacilityOpeningHour> patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\FacilityOpeningHour|false save(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method \App\Model\Entity\FacilityOpeningHour saveOrFail(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method iterable<\App\Model\Entity\FacilityOpeningHour>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\FacilityOpeningHour>|false saveMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\FacilityOpeningHour>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\FacilityOpeningHour> saveManyOrFail(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\FacilityOpeningHour>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\FacilityOpeningHour>|false deleteMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\FacilityOpeningHour>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\FacilityOpeningHour> deleteManyOrFail(iterable $entities, array $options = [])
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class FacilityOpeningHoursTable extends Table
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

        $this->setTable('facility_opening_hours');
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
            ->integer('day_of_week', '曜日は数値で指定してください。')
            ->requirePresence('day_of_week', 'create', '曜日は必須です。')
            ->notEmptyString('day_of_week', '曜日は必須です。')
            ->range('day_of_week', [0, 7], '曜日は0（日）〜7（祝日）の範囲で指定してください。');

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
            ->boolean('is_unconfirmed')
            ->notEmptyString('is_unconfirmed');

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
