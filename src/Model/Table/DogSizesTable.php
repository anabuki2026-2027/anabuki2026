<?php
declare(strict_types=1);

/*
 * 【このファイルは？】
 * dog_sizes（犬サイズマスタ）テーブルをあつかう Table クラスです。
 * 小型・中型・大型などの犬サイズ区分の検索・保存や入力チェックを行います。
 *
 * 【担当】B チーム
 * 【くわしく】docs/FILES.md
 */

namespace App\Model\Table;

use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * DogSizes Model
 *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class DogSizesTable extends Table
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

        $this->setTable('dog_sizes');
        $this->setDisplayField('name');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');

        $this->hasMany('DogProfiles', [
            'foreignKey' => 'dog_size_id',
        ]);
        $this->hasMany('FacilityDogSizes', [
            'foreignKey' => 'dog_size_id',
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
            ->scalar('size_code')
            ->maxLength('size_code', 10)
            ->requirePresence('size_code', 'create')
            ->notEmptyString('size_code')
            ->add('size_code', 'unique', ['rule' => 'validateUnique', 'provider' => 'table']);

        $validator
            ->scalar('name')
            ->maxLength('name', 50)
            ->requirePresence('name', 'create')
            ->notEmptyString('name');

        $validator
            ->integer('display_order')
            ->notEmptyString('display_order');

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
        $rules->add($rules->isUnique(['size_code']), ['errorField' => 'size_code']);

        return $rules;
    }
}
