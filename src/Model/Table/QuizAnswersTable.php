<?php
declare(strict_types=1);

/*
 * 【このファイルは？】
 * quiz_answers（クイズ個別回答履歴）テーブルをあつかう Table クラスです。
 * クイズの1問ごとの回答内容の検索・保存や入力チェックを行います。
 *
 * 【担当】B チーム
 * 【くわしく】docs/FILES.md
 */

namespace App\Model\Table;

use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * QuizAnswers Model
 *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class QuizAnswersTable extends Table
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

        $this->setTable('quiz_answers');
        $this->setDisplayField('id');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp', [
            'events' => [
                'Model.beforeSave' => [
                    'created' => 'new',
                ],
            ],
        ]);

        $this->belongsTo('QuizAttempts', [
            'foreignKey' => 'quiz_attempt_id',
            'joinType' => 'INNER',
        ]);
        $this->belongsTo('QuizQuestions', [
            'foreignKey' => 'quiz_question_id',
            'joinType' => 'INNER',
        ]);
        $this->belongsTo('SelectedOptions', [
            'foreignKey' => 'selected_option_id',
            'className' => 'QuizOptions',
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
            ->notEmptyString('quiz_attempt_id');

        $validator
            ->notEmptyString('quiz_question_id');

        $validator
            ->notEmptyString('selected_option_id');

        $validator
            ->boolean('is_correct')
            ->notEmptyString('is_correct');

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
            $rules->isUnique(['quiz_attempt_id', 'quiz_question_id']),
            [
                'errorField' => 'quiz_attempt_id',
                'message' => __('This combination of quiz_attempt_id and quiz_question_id already exists'),
            ],
        );
        $rules->add($rules->existsIn(['quiz_attempt_id'], 'QuizAttempts'), ['errorField' => 'quiz_attempt_id']);
        $rules->add($rules->existsIn(['quiz_question_id'], 'QuizQuestions'), ['errorField' => 'quiz_question_id']);
        $rules->add(
            $rules->existsIn(['selected_option_id'], 'SelectedOptions'),
            ['errorField' => 'selected_option_id'],
        );

        return $rules;
    }
}
