<?php
declare(strict_types=1);

/*
 * 【このファイルは？】
 * facility_pet_conditions（施設同伴条件）テーブルをあつかう Table クラスです。
 * 同伴できる犬の条件や注意事項の検索・保存や入力チェックを行います。
 *
 * 【担当】B チーム
 * 【くわしく】docs/FILES.md
 */

namespace App\Model\Table;

use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * FacilityPetConditions Model
 *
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
                        ->inList(
                            'status',
                            ['supported', 'unsupported', 'conditional', 'unconfirmed'],
                            '同伴条件の状態が正しくありません。',
                        );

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
