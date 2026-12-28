<?php
declare(strict_types=1);

/*
 * 【このファイルは？】
 * facility_accessibilities（施設バリアフリー情報）テーブルをあつかう Table クラスです。
 * 段差やバリアフリー設備などの情報の検索・保存や入力チェックを行います。
 *
 * 【担当】B チーム
 * 【くわしく】docs/FILES.md
 */

namespace App\Model\Table;

use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * FacilityAccessibilities Model
 *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class FacilityAccessibilitiesTable extends Table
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

        $this->setTable('facility_accessibilities');
        $this->setDisplayField('id');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');

        $this->belongsTo('Facilities', [
            'foreignKey' => 'facility_id',
            'joinType' => 'INNER',
        ]);
        $this->belongsTo('ConfirmedByUsers', [
            'foreignKey' => 'confirmed_by_user_id',
            'className' => 'Users',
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
            ->scalar('wheelchair_toilet')
            ->maxLength('wheelchair_toilet', 20)
            ->notEmptyString('wheelchair_toilet')
            ->inList('wheelchair_toilet', ['yes', 'no', 'unconfirmed'], '車椅子対応トイレの値が正しくありません。');

        $validator
            ->scalar('elevator')
            ->maxLength('elevator', 20)
            ->notEmptyString('elevator')
            ->inList('elevator', ['yes', 'no', 'unconfirmed'], 'エレベーターの値が正しくありません。');

        $validator
            ->scalar('assistance_dog_info')
            ->maxLength('assistance_dog_info', 20)
            ->notEmptyString('assistance_dog_info')
            ->inList('assistance_dog_info', ['yes', 'no', 'unconfirmed'], '補助犬対応の値が正しくありません。');

        $validator
            ->date('confirmed_date')
            ->allowEmptyDate('confirmed_date');

        $validator
            ->allowEmptyString('confirmed_by_user_id');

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
        $rules->add(
            $rules->existsIn(['confirmed_by_user_id'], 'ConfirmedByUsers'),
            ['errorField' => 'confirmed_by_user_id'],
        );

        return $rules;
    }
}
