<?php
declare(strict_types=1);

/*
 * 【このファイルは？】
 * report_action_histories（口コミ通報対応履歴）テーブルをあつかう Table クラスです。
 * 口コミ通報に対する運営の対応履歴の検索・保存や入力チェックを行います。
 *
 * 【担当】B チーム
 * 【くわしく】docs/FILES.md
 */

namespace App\Model\Table;

use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * ReportActionHistories Model
 *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class ReportActionHistoriesTable extends Table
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

        $this->setTable('report_action_histories');
        $this->setDisplayField('action_type');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp', [
            'events' => [
                'Model.beforeSave' => [
                    'created' => 'new',
                ],
            ],
        ]);

        $this->belongsTo('ReviewReports', [
            'foreignKey' => 'review_report_id',
            'joinType' => 'INNER',
        ]);
        $this->belongsTo('Users', [
            'foreignKey' => 'user_id',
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
            ->notEmptyString('review_report_id');

        $validator
            ->notEmptyString('user_id');

        $validator
            ->scalar('action_type')
            ->maxLength('action_type', 30)
            ->requirePresence('action_type', 'create')
            ->notEmptyString('action_type');

        $validator
            ->scalar('judgment_reason')
            ->requirePresence('judgment_reason', 'create')
            ->notEmptyString('judgment_reason');

        $validator
            ->scalar('previous_status')
            ->maxLength('previous_status', 20)
            ->allowEmptyString('previous_status');

        $validator
            ->scalar('new_status')
            ->maxLength('new_status', 20)
            ->allowEmptyString('new_status');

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
        $rules->add($rules->existsIn(['review_report_id'], 'ReviewReports'), ['errorField' => 'review_report_id']);
        $rules->add($rules->existsIn(['user_id'], 'Users'), ['errorField' => 'user_id']);

        return $rules;
    }
}
