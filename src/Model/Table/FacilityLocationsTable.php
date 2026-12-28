<?php
declare(strict_types=1);

/*
 * 【このファイルは？】
 * facility_locations（施設位置情報・アクセス）テーブルをあつかう Table クラスです。
 * 施設の住所・位置・アクセス方法の検索・保存や入力チェックを行います。
 *
 * 【担当】B チーム
 * 【くわしく】docs/FILES.md
 */

namespace App\Model\Table;

use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * FacilityLocations Model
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
