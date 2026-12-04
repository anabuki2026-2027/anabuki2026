<?php
declare(strict_types=1);

/*
 * 【このファイルは？】
 * facility_accessibilities テーブル（施設バリアフリー情報）全体をあつかうファイル。
 * 車椅子対応トイレ・エレベーター・補助犬受入の入力チェックを書く。
 *
 * 【担当】B チーム
 * 【くわしく】docs/FILES.md
 */

namespace App\Model\Table;

use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * FacilityAccessibilities テーブル
 *
 * @property \App\Model\Table\FacilitiesTable&\Cake\ORM\Association\BelongsTo $Facilities
 * @property \App\Model\Table\UsersTable&\Cake\ORM\Association\BelongsTo $ConfirmedByUsers
 * @method \App\Model\Entity\FacilityAccessibility newEmptyEntity()
 * @method \App\Model\Entity\FacilityAccessibility newEntity(array $data, array $options = [])
 * @method \App\Model\Entity\FacilityAccessibility get(mixed $primaryKey, array|string $finder = 'all', \Psr\SimpleCache\CacheInterface|string|null $cache = null, \Closure|string|null $cacheKey = null, mixed ...$args)
 * @method \App\Model\Entity\FacilityAccessibility patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method \App\Model\Entity\FacilityAccessibility|false save(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method \App\Model\Entity\FacilityAccessibility saveOrFail(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class FacilityAccessibilitiesTable extends Table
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

        $this->setTable('facility_accessibilities');
        $this->setDisplayField('id');
        $this->setPrimaryKey('id');
        $this->addBehavior('Timestamp');

        $this->belongsTo('Facilities', [
            'foreignKey' => 'facility_id',
            'joinType' => 'INNER',
        ]);
        $this->belongsTo('ConfirmedByUsers', [
            'className' => 'Users',
            'foreignKey' => 'confirmed_by_user_id',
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
            ->scalar('wheelchair_toilet')
            ->maxLength('wheelchair_toilet', 20, '車椅子対応トイレは20文字以内で入力してください')
            ->requirePresence('wheelchair_toilet', 'create', '車椅子対応トイレを入力してください')
            ->notEmptyString('wheelchair_toilet', '車椅子対応トイレを入力してください');

        $validator
            ->scalar('elevator')
            ->maxLength('elevator', 20, 'エレベーターは20文字以内で入力してください')
            ->requirePresence('elevator', 'create', 'エレベーターを入力してください')
            ->notEmptyString('elevator', 'エレベーターを入力してください');

        $validator
            ->scalar('assistance_dog_info')
            ->maxLength('assistance_dog_info', 20, '補助犬受入は20文字以内で入力してください')
            ->requirePresence('assistance_dog_info', 'create', '補助犬受入を入力してください')
            ->notEmptyString('assistance_dog_info', '補助犬受入を入力してください');

        $validator
            ->date('confirmed_date')
            ->allowEmptyDate('confirmed_date');

        $validator
            ->integer('confirmed_by_user_id')
            ->allowEmptyString('confirmed_by_user_id');

        $validator
            ->dateTime('created')
            ->allowEmptyDateTime('created');

        $validator
            ->dateTime('modified')
            ->allowEmptyDateTime('modified');

        return $validator;
    }

    /**
     * 保存前のチェック（1施設1行・外部キーの存在）を定義する。
     *
     * @param \Cake\ORM\RulesChecker $rules ルールチェッカー
     * @return \Cake\ORM\RulesChecker
     */
    public function buildRules(RulesChecker $rules): RulesChecker
    {
        $rules->add($rules->isUnique(['facility_id']), ['errorField' => 'facility_id']);
        $rules->add($rules->existsIn(['facility_id'], 'Facilities'));
        $rules->add($rules->existsIn(['confirmed_by_user_id'], 'ConfirmedByUsers'));

        return $rules;
    }
}
