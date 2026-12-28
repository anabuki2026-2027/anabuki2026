<?php
declare(strict_types=1);

/*
 * 【このファイルは？】
 * dog_profiles（愛犬プロフィール）テーブルをあつかう Table クラスです。
 * 会員ごとの愛犬のプロフィールの検索・保存や入力チェックを行います。
 *
 * 【担当】B チーム
 * 【くわしく】docs/FILES.md
 */

namespace App\Model\Table;

use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * DogProfiles Model
 *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class DogProfilesTable extends Table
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

        $this->setTable('dog_profiles');
        $this->setDisplayField('dog_name');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');

        $this->belongsTo('Users', [
            'foreignKey' => 'user_id',
            'joinType' => 'INNER',
        ]);
        $this->belongsTo('DogBreeds', [
            'foreignKey' => 'dog_breed_id',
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
            ->notEmptyString('user_id')
            ->add('user_id', 'unique', ['rule' => 'validateUnique', 'provider' => 'table']);

        $validator
            ->scalar('dog_name')
            ->maxLength('dog_name', 50)
            ->requirePresence('dog_name', 'create')
            ->notEmptyString('dog_name');

        $validator
            ->integer('dog_breed_id')
            ->notEmptyString('dog_breed_id');

        $validator
            ->integer('dog_size_id')
            ->notEmptyString('dog_size_id');

        $validator
            ->scalar('image_path')
            ->maxLength('image_path', 255)
            ->allowEmptyString('image_path');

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
        $rules->add($rules->isUnique(['user_id']), ['errorField' => 'user_id']);
        $rules->add($rules->existsIn(['user_id'], 'Users'), ['errorField' => 'user_id']);
        $rules->add($rules->existsIn(['dog_breed_id'], 'DogBreeds'), ['errorField' => 'dog_breed_id']);
        $rules->add($rules->existsIn(['dog_size_id'], 'DogSizes'), ['errorField' => 'dog_size_id']);

        return $rules;
    }
}
