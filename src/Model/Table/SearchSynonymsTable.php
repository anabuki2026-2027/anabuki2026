<?php
declare(strict_types=1);

/*
 * 【このファイルは？】
 * search_synonyms（AI相談表記揺れマスタ）テーブルをあつかう Table クラスです。
 * AI相談で表記が揺れる言葉の統一ルールの検索・保存や入力チェックを行います。
 *
 * 【担当】B チーム
 * 【くわしく】docs/FILES.md
 */

namespace App\Model\Table;

use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * SearchSynonyms Model
 *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class SearchSynonymsTable extends Table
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

        $this->setTable('search_synonyms');
        $this->setDisplayField('keyword');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');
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
            ->scalar('keyword')
            ->maxLength('keyword', 100)
            ->requirePresence('keyword', 'create')
            ->notEmptyString('keyword');

        $validator
            ->scalar('normalized_code')
            ->maxLength('normalized_code', 50)
            ->requirePresence('normalized_code', 'create')
            ->notEmptyString('normalized_code');

        $validator
            ->scalar('category_type')
            ->maxLength('category_type', 50)
            ->requirePresence('category_type', 'create')
            ->notEmptyString('category_type');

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
        $rules->add(
            $rules->isUnique(['keyword', 'category_type']),
            [
                'errorField' => 'keyword',
                'message' => __('This combination of keyword and category_type already exists'),
            ],
        );

        return $rules;
    }
}
