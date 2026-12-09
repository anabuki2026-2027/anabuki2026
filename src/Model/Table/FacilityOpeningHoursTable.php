<?php
declare(strict_types=1);

/*
 * 【このファイルは？】
 * facility_opening_hours テーブル（施設営業時間・通常）全体をあつかうファイル。
 * 曜日ごとの開店・閉店時刻の入力チェックを書く。
 *
 * 【担当】B チーム
 * 【くわしく】docs/FILES.md
 */

namespace App\Model\Table;

use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * FacilityOpeningHours テーブル
 *
 * @property \App\Model\Table\FacilitiesTable&\Cake\ORM\Association\BelongsTo $Facilities
 * @method \App\Model\Entity\FacilityOpeningHour newEmptyEntity()
 * @method \App\Model\Entity\FacilityOpeningHour newEntity(array $data, array $options = [])
 * @method \App\Model\Entity\FacilityOpeningHour get(mixed $primaryKey, array|string $finder = 'all', \Psr\SimpleCache\CacheInterface|string|null $cache = null, \Closure|string|null $cacheKey = null, mixed ...$args)
 * @method \App\Model\Entity\FacilityOpeningHour patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method \App\Model\Entity\FacilityOpeningHour|false save(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method \App\Model\Entity\FacilityOpeningHour saveOrFail(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class FacilityOpeningHoursTable extends Table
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

        $this->setTable('facility_opening_hours');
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
            ->integer('day_of_week')
            ->requirePresence('day_of_week', 'create', '曜日を選んでください');

        $validator
            ->time('open_time', '開店時刻は時刻の形式で入力してください')
            ->allowEmptyTime('open_time');

        $validator
            ->time('close_time', '閉店時刻は時刻の形式で入力してください')
            ->allowEmptyTime('close_time');

        $validator
            ->boolean('is_closed');

        // 未確認フラグはプログラム側で判定するので、必須チェックはしない
        $validator
            ->boolean('is_unconfirmed');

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
