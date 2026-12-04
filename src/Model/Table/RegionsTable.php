<?php
declare(strict_types=1);

/*
 * 【このファイルは？】
 * regions テーブル（地域・エリアマスタ）全体をあつかうファイル。
 * 都道府県・市区町村の親子関係と、施設位置情報とのつながりを書く。
 *
 * 【担当】B チーム
 * 【くわしく】docs/FILES.md
 */

namespace App\Model\Table;

use ArrayObject;
use Cake\Datasource\EntityInterface;
use Cake\Event\EventInterface;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * Regions テーブル
 *
 * @property \App\Model\Table\RegionsTable&\Cake\ORM\Association\BelongsTo $ParentRegions
 * @property \App\Model\Table\RegionsTable&\Cake\ORM\Association\HasMany $ChildRegions
 * @property \App\Model\Table\FacilityLocationsTable&\Cake\ORM\Association\HasMany $FacilityLocations
 * @method \App\Model\Entity\Region newEmptyEntity()
 * @method \App\Model\Entity\Region newEntity(array $data, array $options = [])
 * @method \App\Model\Entity\Region get(mixed $primaryKey, array|string $finder = 'all', \Psr\SimpleCache\CacheInterface|string|null $cache = null, \Closure|string|null $cacheKey = null, mixed ...$args)
 * @method \App\Model\Entity\Region patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method \App\Model\Entity\Region|false save(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method \App\Model\Entity\Region saveOrFail(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class RegionsTable extends Table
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

        $this->setTable('regions');
        $this->setDisplayField('name');
        $this->setPrimaryKey('id');
        $this->addBehavior('Timestamp');

        // 親子関係（parent_id が自分自身の regions.id を指す）
        $this->belongsTo('ParentRegions', [
            'className' => 'Regions',
            'foreignKey' => 'parent_id',
        ]);
        $this->hasMany('ChildRegions', [
            'className' => 'Regions',
            'foreignKey' => 'parent_id',
        ]);

        $this->hasMany('FacilityLocations', [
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
            ->integer('parent_id')
            ->allowEmptyString('parent_id');

        $validator
            ->scalar('name')
            ->maxLength('name', 50, '地域名は50文字以内で入力してください')
            ->requirePresence('name', 'create', '地域名を入力してください')
            ->notEmptyString('name', '地域名を入力してください');

        $validator
            ->scalar('region_code')
            ->maxLength('region_code', 20, '地域コードは20文字以内で入力してください')
            ->allowEmptyString('region_code');

        $validator
            ->integer('level')
            ->requirePresence('level', 'create', '種別を入力してください')
            ->inList('level', [1, 2], '種別は1（都道府県）または2（市区町村）を選んでください');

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
     * 保存前のチェック（重複禁止・親地域の存在）を定義する。
     *
     * @param \Cake\ORM\RulesChecker $rules ルールチェッカー
     * @return \Cake\ORM\RulesChecker
     */
    public function buildRules(RulesChecker $rules): RulesChecker
    {
        $rules->add($rules->isUnique(['region_code'], [
            'errorField' => 'region_code',
            'allowMultipleNulls' => true,
        ]));
        $rules->add($rules->existsIn(['parent_id'], 'ParentRegions'));

        return $rules;
    }

    /**
     * 空文字の地域コードを NULL にそろえる。
     *
     * @param \Cake\Event\EventInterface $event イベント
     * @param \Cake\Datasource\EntityInterface $entity 保存するデータ
     * @param \ArrayObject<string, mixed> $options 保存の設定
     * @return void
     */
    public function beforeSave(EventInterface $event, EntityInterface $entity, ArrayObject $options): void
    {
        if ($entity->get('region_code') === '') {
            $entity->set('region_code', null);
        }
    }
}
