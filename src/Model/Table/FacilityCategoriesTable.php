<?php
declare(strict_types=1);

/*
 * 【このファイルは？】
 * facility_categories テーブル（施設カテゴリマスタ）全体をあつかうファイル。
 * カテゴリ名の入力チェックと、施設とのつながりを書く。
 *
 * 【担当】B チーム
 * 【くわしく】docs/FILES.md
 */

namespace App\Model\Table;

use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * FacilityCategories テーブル
 *
 * @property \App\Model\Table\FacilitiesTable&\Cake\ORM\Association\HasMany $Facilities
 * @method \App\Model\Entity\FacilityCategory newEmptyEntity()
 * @method \App\Model\Entity\FacilityCategory newEntity(array $data, array $options = [])
 * @method \App\Model\Entity\FacilityCategory get(mixed $primaryKey, array|string $finder = 'all', \Psr\SimpleCache\CacheInterface|string|null $cache = null, \Closure|string|null $cacheKey = null, mixed ...$args)
 * @method \App\Model\Entity\FacilityCategory patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method \App\Model\Entity\FacilityCategory|false save(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method \App\Model\Entity\FacilityCategory saveOrFail(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class FacilityCategoriesTable extends Table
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

        $this->setTable('facility_categories');
        $this->setDisplayField('name');
        $this->setPrimaryKey('id');
        $this->addBehavior('Timestamp');

        $this->hasMany('Facilities', [
            'foreignKey' => 'facility_category_id',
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
            ->scalar('name')
            ->maxLength('name', 50, 'カテゴリ名は50文字以内で入力してください')
            ->requirePresence('name', 'create', 'カテゴリ名を入力してください')
            ->notEmptyString('name', 'カテゴリ名を入力してください');

        $validator
            ->integer('display_order')
            ->requirePresence('display_order', 'create', '表示順を入力してください');

        $validator
            ->dateTime('created')
            ->allowEmptyDateTime('created');

        $validator
            ->dateTime('modified')
            ->allowEmptyDateTime('modified');

        return $validator;
    }

    /**
     * 保存前のチェック（カテゴリ名の重複禁止）を定義する。
     *
     * @param \Cake\ORM\RulesChecker $rules ルールチェッカー
     * @return \Cake\ORM\RulesChecker
     */
    public function buildRules(RulesChecker $rules): RulesChecker
    {
        $rules->add($rules->isUnique(['name']), ['errorField' => 'name']);

        return $rules;
    }
}
