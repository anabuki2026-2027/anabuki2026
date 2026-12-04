<?php
declare(strict_types=1);

/*
 * 【このファイルは？】
 * facility_locations テーブル（施設位置情報・アクセス）全体をあつかうファイル。
 * 施設の住所・最寄り駅・緯度経度の入力チェックを書く。
 *
 * 【担当】B チーム
 * 【くわしく】docs/FILES.md
 */

namespace App\Model\Table;

use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * FacilityLocations テーブル
 *
 * @property \App\Model\Table\FacilitiesTable&\Cake\ORM\Association\BelongsTo $Facilities
 * @property \App\Model\Table\RegionsTable&\Cake\ORM\Association\BelongsTo $Regions
 * @method \App\Model\Entity\FacilityLocation newEmptyEntity()
 * @method \App\Model\Entity\FacilityLocation newEntity(array $data, array $options = [])
 * @method \App\Model\Entity\FacilityLocation get(mixed $primaryKey, array|string $finder = 'all', \Psr\SimpleCache\CacheInterface|string|null $cache = null, \Closure|string|null $cacheKey = null, mixed ...$args)
 * @method \App\Model\Entity\FacilityLocation patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method \App\Model\Entity\FacilityLocation|false save(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method \App\Model\Entity\FacilityLocation saveOrFail(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class FacilityLocationsTable extends Table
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

        $this->setTable('facility_locations');
        $this->setDisplayField('id');
        $this->setPrimaryKey('id');
        $this->addBehavior('Timestamp');

        $this->belongsTo('Facilities', [
            'foreignKey' => 'facility_id',
            'joinType' => 'INNER',
        ]);
        $this->belongsTo('Regions', [
            'foreignKey' => 'region_id',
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
            ->integer('region_id')
            ->allowEmptyString('region_id');

        $validator
            ->scalar('prefecture')
            ->maxLength('prefecture', 10, '都道府県は10文字以内で入力してください')
            ->requirePresence('prefecture', 'create', '都道府県を入力してください')
            ->notEmptyString('prefecture', '都道府県を入力してください');

        $validator
            ->scalar('city')
            ->maxLength('city', 50, '市区町村は50文字以内で入力してください')
            ->requirePresence('city', 'create', '市区町村を入力してください')
            ->notEmptyString('city', '市区町村を入力してください');

        $validator
            ->scalar('address_detail')
            ->maxLength('address_detail', 100, '番地・建物名は100文字以内で入力してください')
            ->allowEmptyString('address_detail');

        $validator
            ->scalar('station_name')
            ->maxLength('station_name', 50, '最寄り駅は50文字以内で入力してください')
            ->allowEmptyString('station_name');

        $validator
            ->nonNegativeInteger('walk_minutes', '徒歩分数は0以上の整数で入力してください')
            ->allowEmptyString('walk_minutes');

        $validator
            ->scalar('access_text')
            ->maxLength('access_text', 200, '交通アクセス詳細は200文字以内で入力してください')
            ->allowEmptyString('access_text');

        $validator
            ->decimal('latitude', null, '緯度は小数で入力してください')
            ->range('latitude', [-90, 90], '緯度は-90〜90の範囲で入力してください')
            ->allowEmptyString('latitude');

        $validator
            ->decimal('longitude', null, '経度は小数で入力してください')
            ->range('longitude', [-180, 180], '経度は-180〜180の範囲で入力してください')
            ->allowEmptyString('longitude');

        // 座標欠損フラグはプログラム側で判定するので、必須チェックはしない
        $validator
            ->boolean('is_coordinates_missing');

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
        $rules->add($rules->existsIn(['region_id'], 'Regions'));

        return $rules;
    }
}
