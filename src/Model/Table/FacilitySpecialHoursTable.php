<?php
declare(strict_types=1);

/*
 * 【このファイルは？】
 * facility_special_hours テーブル（日付指定の臨時営業時間・特別休業日）全体をあつかうファイル。
 *
 * 【担当】B チーム
 * 【くわしく】docs/FILES.md
 */

namespace App\Model\Table;

use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * FacilitySpecialHours テーブル
 *
 * @property \App\Model\Table\FacilitiesTable&\Cake\ORM\Association\BelongsTo $Facilities
 * @method \App\Model\Entity\FacilitySpecialHour newEmptyEntity()
 * @method \App\Model\Entity\FacilitySpecialHour newEntity(array $data, array $options = [])
 * @method \App\Model\Entity\FacilitySpecialHour get(mixed $primaryKey, array|string $finder = 'all', \Psr\SimpleCache\CacheInterface|string|null $cache = null, \Closure|string|null $cacheKey = null, mixed ...$args)
 * @method \App\Model\Entity\FacilitySpecialHour patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method \App\Model\Entity\FacilitySpecialHour|false save(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method \App\Model\Entity\FacilitySpecialHour saveOrFail(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class FacilitySpecialHoursTable extends Table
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

        $this->setTable('facility_special_hours');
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
            ->date('target_date')
            ->requirePresence('target_date', 'create', '対象日付を入力してください')
            ->notEmptyDate('target_date', '対象日付を入力してください');

        $validator
            ->time('open_time', '特別開店時刻は時刻の形式で入力してください')
            ->allowEmptyTime('open_time');

        $validator
            ->time('close_time', '特別閉店時刻は時刻の形式で入力してください')
            ->allowEmptyTime('close_time');

        $validator
            ->boolean('is_closed');

        $validator
            ->scalar('note')
            ->maxLength('note', 255, '補足理由は255文字以内で入力してください')
            ->allowEmptyString('note');

        $validator
            ->dateTime('created')
            ->allowEmptyDateTime('created');

        $validator
            ->dateTime('modified')
            ->allowEmptyDateTime('modified');

        return $validator;
    }

    /**
     * 保存前のチェック（施設の存在）を定義する。
     *
     * @param \Cake\ORM\RulesChecker $rules ルールチェッカー
     * @return \Cake\ORM\RulesChecker
     */
    public function buildRules(RulesChecker $rules): RulesChecker
    {
        $rules->add($rules->existsIn(['facility_id'], 'Facilities'));

        return $rules;
    }
}
