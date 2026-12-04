<?php
declare(strict_types=1);

/*
 * 【このファイルは？】
 * facilities テーブル（施設基本情報）全体をあつかうファイル。
 * 施設の登録・検索・入力チェックと、施設にぶら下がる各テーブルとのつながりを書く。
 *
 * 【担当】B チーム
 * 【くわしく】docs/FILES.md
 */

namespace App\Model\Table;

use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * Facilities テーブル
 *
 * @property \App\Model\Table\FacilityCategoriesTable&\Cake\ORM\Association\BelongsTo $FacilityCategories
 * @property \App\Model\Table\FacilityLocationsTable&\Cake\ORM\Association\HasOne $FacilityLocations
 * @property \App\Model\Table\FacilityPetConditionsTable&\Cake\ORM\Association\HasOne $FacilityPetConditions
 * @property \App\Model\Table\FacilityAccessibilitiesTable&\Cake\ORM\Association\HasOne $FacilityAccessibilities
 * @property \App\Model\Table\FacilityOpeningHoursTable&\Cake\ORM\Association\HasMany $FacilityOpeningHours
 * @property \App\Model\Table\FacilitySpecialHoursTable&\Cake\ORM\Association\HasMany $FacilitySpecialHours
 * @property \App\Model\Table\FacilityPhotosTable&\Cake\ORM\Association\HasMany $FacilityPhotos
 * @property \App\Model\Table\FacilityManagersTable&\Cake\ORM\Association\HasMany $FacilityManagers
 * @method \App\Model\Entity\Facility newEmptyEntity()
 * @method \App\Model\Entity\Facility newEntity(array $data, array $options = [])
 * @method \App\Model\Entity\Facility get(mixed $primaryKey, array|string $finder = 'all', \Psr\SimpleCache\CacheInterface|string|null $cache = null, \Closure|string|null $cacheKey = null, mixed ...$args)
 * @method \App\Model\Entity\Facility patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method \App\Model\Entity\Facility|false save(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method \App\Model\Entity\Facility saveOrFail(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class FacilitiesTable extends Table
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

        $this->setTable('facilities');
        $this->setDisplayField('facility_name');
        $this->setPrimaryKey('id');
        $this->addBehavior('Timestamp');

        $this->belongsTo('FacilityCategories', [
            'foreignKey' => 'facility_category_id',
            'joinType' => 'INNER',
        ]);

        // 施設1件につき1行の情報（1対1）
        $this->hasOne('FacilityLocations', ['foreignKey' => 'facility_id']);
        $this->hasOne('FacilityPetConditions', ['foreignKey' => 'facility_id']);
        $this->hasOne('FacilityAccessibilities', ['foreignKey' => 'facility_id']);

        // 施設1件に複数ぶら下がる情報（1対多）
        $this->hasMany('FacilityOpeningHours', ['foreignKey' => 'facility_id']);
        $this->hasMany('FacilitySpecialHours', ['foreignKey' => 'facility_id']);
        $this->hasMany('FacilityPhotos', ['foreignKey' => 'facility_id']);
        $this->hasMany('FacilityManagers', ['foreignKey' => 'facility_id']);

        // 削除時に子テーブルを一緒に消すかは、テーブル定義書の ON DELETE に合わせて
        // あとで dependent を設定する（今は DB 側の設定にまかせる）。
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
            ->scalar('facility_code')
            ->maxLength('facility_code', 50, '施設コードは50文字以内で入力してください')
            ->requirePresence('facility_code', 'create', '施設コードを入力してください')
            ->notEmptyString('facility_code', '施設コードを入力してください');

        $validator
            ->scalar('facility_name')
            ->maxLength('facility_name', 40, '施設名は40文字以内で入力してください')
            ->requirePresence('facility_name', 'create', '施設名を入力してください')
            ->notEmptyString('facility_name', '施設名を入力してください');

        $validator
            ->integer('facility_category_id')
            ->requirePresence('facility_category_id', 'create', 'カテゴリを選んでください');

        $validator
            ->scalar('description')
            ->maxLength('description', 300, '施設紹介文は300文字以内で入力してください')
            ->requirePresence('description', 'create', '施設紹介文を入力してください')
            ->notEmptyString('description', '施設紹介文を入力してください');

        $validator
            ->scalar('phone_number')
            ->maxLength('phone_number', 20, '電話番号は20文字以内で入力してください')
            ->allowEmptyString('phone_number');

        $validator
            ->scalar('budget')
            ->maxLength('budget', 40, '予算目安は40文字以内で入力してください')
            ->allowEmptyString('budget');

        $validator
            ->boolean('is_all_year_open');

        // status は画面から変えられない（運営側で設定する）ので、必須チェックはしない
        $validator
            ->scalar('status')
            ->maxLength('status', 20, 'ステータスは20文字以内で入力してください');

        $validator
            ->date('reopen_date')
            ->allowEmptyDate('reopen_date');

        $validator
            ->dateTime('created')
            ->allowEmptyDateTime('created');

        $validator
            ->dateTime('modified')
            ->allowEmptyDateTime('modified');

        return $validator;
    }

    /**
     * 保存前のチェック（施設コードの重複禁止・カテゴリの存在）を定義する。
     *
     * @param \Cake\ORM\RulesChecker $rules ルールチェッカー
     * @return \Cake\ORM\RulesChecker
     */
    public function buildRules(RulesChecker $rules): RulesChecker
    {
        $rules->add($rules->isUnique(['facility_code']), ['errorField' => 'facility_code']);
        $rules->add($rules->existsIn(['facility_category_id'], 'FacilityCategories'));

        return $rules;
    }
}
