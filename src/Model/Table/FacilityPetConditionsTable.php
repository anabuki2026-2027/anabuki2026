<?php
declare(strict_types=1);

/*
 * 【このファイルは？】
 * facility_pet_conditions テーブル（施設同伴条件）全体をあつかうファイル。
 * ペット同伴のルール・注意事項の入力チェックを書く。
 *
 * 【担当】B チーム
 * 【くわしく】docs/FILES.md
 */

namespace App\Model\Table;

use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * FacilityPetConditions テーブル
 *
 * @property \App\Model\Table\FacilitiesTable&\Cake\ORM\Association\BelongsTo $Facilities
 * @method \App\Model\Entity\FacilityPetCondition newEmptyEntity()
 * @method \App\Model\Entity\FacilityPetCondition newEntity(array $data, array $options = [])
 * @method \App\Model\Entity\FacilityPetCondition get(mixed $primaryKey, array|string $finder = 'all', \Psr\SimpleCache\CacheInterface|string|null $cache = null, \Closure|string|null $cacheKey = null, mixed ...$args)
 * @method \App\Model\Entity\FacilityPetCondition patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method \App\Model\Entity\FacilityPetCondition|false save(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method \App\Model\Entity\FacilityPetCondition saveOrFail(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class FacilityPetConditionsTable extends Table
{
    /**
     * テーブル名・表示項目・関連テーブルを設定する。
     *
     * @param array<string, mixed> $config 設定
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
     * 入力チェックのルールを定義する。
     *
     * @param \Cake\Validation\Validator $validator バリデータ
     * @return \Cake\Validation\Validator
     */
    public function validationDefault(Validator $validator): Validator
    {
        $validator
            ->integer('facility_id')
            ->requirePresence('facility_id', 'create', '施設IDを指定してください');

        $validator
            ->scalar('available_area')
            ->maxLength('available_area', 50, '同伴可能エリアは50文字以内で入力してください')
            ->allowEmptyString('available_area');

        $validator
            ->scalar('lead_rule')
            ->maxLength('lead_rule', 50, 'リード着用ルールは50文字以内で入力してください')
            ->allowEmptyString('lead_rule');

        $validator
            ->scalar('facility_rules')
            ->maxLength('facility_rules', 300, '店舗ルールは300文字以内で入力してください')
            ->allowEmptyString('facility_rules');

        $validator
            ->scalar('notes')
            ->maxLength('notes', 300, '注意事項は300文字以内で入力してください')
            ->allowEmptyString('notes');

        // status は画面から変えられない（運営側で設定する）ので、必須チェックはしない
        $validator
            ->scalar('status')
            ->maxLength('status', 20, 'ステータスは20文字以内で入力してください');

        $validator
            ->dateTime('last_confirmed')
            ->allowEmptyDateTime('last_confirmed');

        $validator
            ->dateTime('created')
            ->allowEmptyDateTime('created');

        $validator
            ->dateTime('modified')
            ->allowEmptyDateTime('modified');

        return $validator;
    }

    /**
     * 保存前のチェック（1施設1行・施設の存在）を定義する。
     *
     * @param \Cake\ORM\RulesChecker $rules ルールチェッカー
     * @return \Cake\ORM\RulesChecker
     */
    public function buildRules(RulesChecker $rules): RulesChecker
    {
        $rules->add($rules->isUnique(['facility_id']), ['errorField' => 'facility_id']);
        $rules->add($rules->existsIn(['facility_id'], 'Facilities'));

        return $rules;
    }
}
