<?php
declare(strict_types=1);

/*
 * 【このファイルは？】
 * facility_managers テーブル（施設管理者の紐付け）全体をあつかうファイル。
 * どの会員がどの施設を管理するかの入力チェックを書く。
 *
 * 【担当】B チーム
 * 【くわしく】docs/FILES.md
 */

namespace App\Model\Table;

use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * FacilityManagers テーブル
 *
 * @property \App\Model\Table\FacilitiesTable&\Cake\ORM\Association\BelongsTo $Facilities
 * @property \App\Model\Table\UsersTable&\Cake\ORM\Association\BelongsTo $Users
 * @method \App\Model\Entity\FacilityManager newEmptyEntity()
 * @method \App\Model\Entity\FacilityManager newEntity(array $data, array $options = [])
 * @method \App\Model\Entity\FacilityManager get(mixed $primaryKey, array|string $finder = 'all', \Psr\SimpleCache\CacheInterface|string|null $cache = null, \Closure|string|null $cacheKey = null, mixed ...$args)
 * @method \App\Model\Entity\FacilityManager patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method \App\Model\Entity\FacilityManager|false save(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method \App\Model\Entity\FacilityManager saveOrFail(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class FacilityManagersTable extends Table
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

        $this->setTable('facility_managers');
        $this->setDisplayField('id');
        $this->setPrimaryKey('id');
        $this->addBehavior('Timestamp');

        $this->belongsTo('Facilities', [
            'foreignKey' => 'facility_id',
            'joinType' => 'INNER',
        ]);
        $this->belongsTo('Users', [
            'foreignKey' => 'user_id',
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
            ->integer('user_id')
            ->requirePresence('user_id', 'create', '管理者の会員IDを指定してください');

        $validator
            ->scalar('role_scope')
            ->maxLength('role_scope', 30, '管理権限範囲は30文字以内で入力してください')
            ->requirePresence('role_scope', 'create', '管理権限範囲を入力してください')
            ->notEmptyString('role_scope', '管理権限範囲を入力してください');

        $validator
            ->dateTime('created')
            ->allowEmptyDateTime('created');

        $validator
            ->dateTime('modified')
            ->allowEmptyDateTime('modified');

        return $validator;
    }

    /**
     * 保存前のチェック（施設・会員の存在）を定義する。
     *
     * @param \Cake\ORM\RulesChecker $rules ルールチェッカー
     * @return \Cake\ORM\RulesChecker
     */
    public function buildRules(RulesChecker $rules): RulesChecker
    {
        $rules->add($rules->existsIn(['facility_id'], 'Facilities'));
        $rules->add($rules->existsIn(['user_id'], 'Users'));

        // 同じ施設に同じ会員を重複登録しない仕様なら、F チームと相談して
        // UNIQUE 制約と isUnique(['facility_id', 'user_id']) を追加する。

        return $rules;
    }
}
