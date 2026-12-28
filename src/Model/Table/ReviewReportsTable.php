<?php
declare(strict_types=1);

/*
 * 【このファイルは？】
 * review_reports（口コミ通報管理）テーブルをあつかう Table クラスです。
 * 口コミに対する通報の内容と状態の検索・保存や入力チェックを行います。
 *
 * 【担当】B チーム
 * 【くわしく】docs/FILES.md
 */

namespace App\Model\Table;

use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * ReviewReports Model
 *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class ReviewReportsTable extends Table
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

        $this->setTable('review_reports');
        $this->setDisplayField('reporter_identifier');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');

        $this->belongsTo('Reviews', [
            'foreignKey' => 'review_id',
        ]);
        $this->belongsTo('ExpertEvaluations', [
            'foreignKey' => 'expert_evaluation_id',
        ]);
        $this->hasMany('ReportActionHistories', [
            'foreignKey' => 'review_report_id',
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
            ->allowEmptyString('review_id');

        $validator
            ->allowEmptyString('expert_evaluation_id');

        $validator
            ->scalar('reporter_identifier')
            ->maxLength('reporter_identifier', 100)
            ->requirePresence('reporter_identifier', 'create', '通報者識別子は必須です。')
            ->notEmptyString('reporter_identifier', '通報者識別子は必須です。');

        $validator
            ->scalar('reason_type')
            ->maxLength('reason_type', 50)
            ->requirePresence('reason_type', 'create', '通報理由区分は必須です。')
            ->notEmptyString('reason_type', '通報理由区分を選択してください。');

        $validator
            ->scalar('reason_detail')
            ->allowEmptyString('reason_detail');

        $validator
            ->scalar('status')
            ->maxLength('status', 20)
            ->notEmptyString('status')
            ->inList('status', ['unhandled', 'checking', 'no_issue', 'hidden'], '通報の状態が正しくありません。');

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
            $rules->isUnique(['review_id', 'reporter_identifier'], ['allowMultipleNulls' => true]),
            [
                'errorField' => 'review_id',
                'message' => __('This combination of review_id and reporter_identifier already exists'),
            ],
        );
        $rules->add(
            $rules->isUnique(['expert_evaluation_id', 'reporter_identifier'], ['allowMultipleNulls' => true]),
            [
                'errorField' => 'expert_evaluation_id',
                'message' => __('This combination of expert_evaluation_id and reporter_identifier already exists'),
            ],
        );
        $rules->add($rules->existsIn(['review_id'], 'Reviews'), ['errorField' => 'review_id']);
        $rules->add(
            $rules->existsIn(['expert_evaluation_id'], 'ExpertEvaluations'),
            ['errorField' => 'expert_evaluation_id'],
        );

        return $rules;
    }
}
