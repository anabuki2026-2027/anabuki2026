<?php
declare(strict_types=1);

/*
 * 【このファイルは？】
 * facility_dog_sizes（施設対応犬サイズ中間テーブル）をあつかう Table クラスです。
 * 施設が受け入れる犬サイズの組み合わせ（中間テーブル）の検索・保存や入力チェックを行います。
 *
 * 【担当】B チーム
 * 【くわしく】docs/FILES.md
 */

namespace App\Model\Table;

use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * FacilityDogSizes Model
 *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class FacilityDogSizesTable extends Table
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

        $this->setTable('facility_dog_sizes');
        $this->setDisplayField('id');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');

        $this->belongsTo('Facilities', [
            'foreignKey' => 'facility_id',
            'joinType' => 'INNER',
        ]);
        $this->belongsTo('DogSizes', [
            'foreignKey' => 'dog_size_id',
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
            ->integer('dog_size_id')
            ->notEmptyString('dog_size_id');

        $validator
            ->boolean('is_allowed')
            ->notEmptyString('is_allowed');

        $validator
            ->scalar('notes')
            ->maxLength('notes', 200)
            ->allowEmptyString('notes');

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
        $rules->add(
            $rules->isUnique(['facility_id', 'dog_size_id']),
            [
                'errorField' => 'facility_id',
                'message' => __('This combination of facility_id and dog_size_id already exists'),
            ],
        );
        $rules->add($rules->existsIn(['facility_id'], 'Facilities'), ['errorField' => 'facility_id']);
        $rules->add($rules->existsIn(['dog_size_id'], 'DogSizes'), ['errorField' => 'dog_size_id']);

        return $rules;
    }
}
