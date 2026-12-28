<?php
declare(strict_types=1);

/*
 * 【このファイルは？】
 * quiz_questions（わんこ知識チェック問題）テーブルをあつかう Table クラスです。
 * わんこ知識チェックの問題文と解説の検索・保存や入力チェックを行います。
 *
 * 【担当】B チーム
 * 【くわしく】docs/FILES.md
 */

namespace App\Model\Table;

use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * QuizQuestions Model
 *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class QuizQuestionsTable extends Table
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

        $this->setTable('quiz_questions');
        $this->setDisplayField('status');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');

        $this->hasMany('QuizAnswers', [
            'foreignKey' => 'quiz_question_id',
        ]);
        $this->hasMany('QuizOptions', [
            'foreignKey' => 'quiz_question_id',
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
            ->scalar('question_text')
            ->requirePresence('question_text', 'create')
            ->notEmptyString('question_text');

        $validator
            ->scalar('explanation')
            ->allowEmptyString('explanation');

        $validator
            ->integer('display_order')
            ->notEmptyString('display_order');

        $validator
            ->scalar('status')
            ->maxLength('status', 20)
            ->notEmptyString('status')
            ->inList('status', ['draft', 'published', 'private'], 'クイズ設問の状態が正しくありません。');

        return $validator;
    }
}
