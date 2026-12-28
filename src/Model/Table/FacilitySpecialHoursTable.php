<?php
declare(strict_types=1);

/*
 * 【このファイルは？】
 * facility_special_hours（日付指定臨時営業時間・特別休業日）テーブルをあつかう Table クラスです。
 * 日付を指定した臨時営業時間や特別休業日の検索・保存や入力チェックを行います。
 *
 * 【担当】B チーム
 * 【くわしく】docs/FILES.md
 */

namespace App\Model\Table;

use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * FacilitySpecialHours Model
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
