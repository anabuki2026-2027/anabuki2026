<?php
declare(strict_types=1);

/*
 * 【このファイルは？】
 * audit_logs（運営変更履歴・監査ログ）テーブルをあつかう Table クラスです。
 * 運営が行ったデータ変更の履歴の検索・保存や入力チェックを行います。
 *
 * 【担当】B チーム
 * 【くわしく】docs/FILES.md
 */

namespace App\Model\Table;

use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * AuditLogs Model
 *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class AuditLogsTable extends Table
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

        $this->setTable('audit_logs');
        $this->setDisplayField('target_table');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp', [
            'events' => [
                'Model.beforeSave' => [
                    'created' => 'new',
                ],
            ],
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
            ->notEmptyString('user_id');

        $validator
            ->scalar('target_table')
            ->maxLength('target_table', 50)
            ->requirePresence('target_table', 'create')
            ->notEmptyString('target_table');

        $validator
            ->requirePresence('target_id', 'create')
            ->notEmptyString('target_id');

        $validator
            ->scalar('action_type')
            ->maxLength('action_type', 30)
            ->requirePresence('action_type', 'create')
            ->notEmptyString('action_type');

        $validator
            ->scalar('reason')
            ->requirePresence('reason', 'create')
            ->notEmptyString('reason');

        $validator
            ->scalar('before_values')
            ->maxLength('before_values', 4294967295)
            ->allowEmptyString('before_values');

        $validator
            ->scalar('after_values')
            ->maxLength('after_values', 4294967295)
            ->allowEmptyString('after_values');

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
        $rules->add($rules->existsIn(['user_id'], 'Users'), ['errorField' => 'user_id']);

        return $rules;
    }
}
