<?php
declare(strict_types=1);

/*
 * 【このファイルは？】
 * regions（地域・エリアマスタ）テーブルをあつかう Table クラスです。
 * 地域・エリアの区分の検索・保存や入力チェックを行います。
 *
 * 【担当】B チーム
 * 【くわしく】docs/FILES.md
 */

namespace App\Model\Table;

use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * Regions Model
 *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class RegionsTable extends Table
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

        $this->setTable('regions');
        $this->setDisplayField('name');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');

        $this->belongsTo('ParentRegions', [
            'className' => 'Regions',
            'foreignKey' => 'parent_id',
        ]);
        $this->hasMany('FacilityLocations', [
            'foreignKey' => 'region_id',
        ]);
        $this->hasMany('ChildRegions', [
            'className' => 'Regions',
            'foreignKey' => 'parent_id',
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
            ->integer('parent_id')
            ->allowEmptyString('parent_id');

        $validator
            ->scalar('name')
            ->maxLength('name', 50)
            ->requirePresence('name', 'create')
            ->notEmptyString('name');

        $validator
            ->scalar('region_code')
            ->maxLength('region_code', 20)
            ->allowEmptyString('region_code')
            ->add('region_code', 'unique', ['rule' => 'validateUnique', 'provider' => 'table']);

        $validator
            ->notEmptyString('level');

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
        $rules->add($rules->isUnique(['region_code'], ['allowMultipleNulls' => true]), ['errorField' => 'region_code']);
        $rules->add($rules->existsIn(['parent_id'], 'ParentRegions'), ['errorField' => 'parent_id']);

        return $rules;
    }
}
