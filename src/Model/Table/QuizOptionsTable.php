<?php
declare(strict_types=1);

/*
 * 【このファイルは？】
 * quiz_options（わんこ知識チェック選択肢）テーブルをあつかう Table クラスです。
 * クイズの問題に用意された選択肢の検索・保存や入力チェックを行います。
 *
 * 【担当】B チーム
 * 【くわしく】docs/FILES.md
 */

namespace App\Model\Table;

use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * QuizOptions Model
 *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class QuizOptionsTable extends Table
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

        $this->setTable('quiz_options');
        $this->setDisplayField('option_text');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');

        $this->belongsTo('QuizQuestions', [
            'foreignKey' => 'quiz_question_id',
            'joinType' => 'INNER',
        ]);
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
            ->notEmptyString('quiz_question_id');

        $validator
            ->scalar('option_text')
            ->maxLength('option_text', 255)
            ->requirePresence('option_text', 'create')
            ->notEmptyString('option_text');

        $validator
            ->boolean('is_correct')
            ->notEmptyString('is_correct');

        $validator
            ->integer('display_order')
            ->notEmptyString('display_order');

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
        $rules->add($rules->existsIn(['quiz_question_id'], 'QuizQuestions'), ['errorField' => 'quiz_question_id']);

        return $rules;
    }
}
