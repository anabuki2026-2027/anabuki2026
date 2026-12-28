<?php
declare(strict_types=1);

/*
 * 【このファイルは？】
 * expert_applications（専門家資格申請）テーブルをあつかう Table クラスです。
 * 専門家として登録する申請内容と審査状況の検索・保存や入力チェックを行います。
 *
 * 【担当】B チーム
 * 【くわしく】docs/FILES.md
 */

namespace App\Model\Table;

use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * ExpertApplications Model
 *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class ExpertApplicationsTable extends Table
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

        $this->setTable('expert_applications');
        $this->setDisplayField('certificate_number');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');

        $this->belongsTo('Users', [
            'foreignKey' => 'user_id',
            'joinType' => 'INNER',
        ]);
        $this->belongsTo('Qualifications', [
            'foreignKey' => 'qualification_id',
            'joinType' => 'INNER',
        ]);
        $this->belongsTo('ReviewerUsers', [
            'foreignKey' => 'reviewer_user_id',
            'className' => 'Users',
        ]);
        $this->hasMany('ExpertApplicationDocuments', [
            'foreignKey' => 'expert_application_id',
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
            ->integer('qualification_id')
            ->notEmptyString('qualification_id');

        $validator
            ->scalar('certificate_number')
            ->maxLength('certificate_number', 100)
            ->requirePresence('certificate_number', 'create')
            ->notEmptyString('certificate_number');

        $validator
            ->date('expires_on')
            ->allowEmptyDate('expires_on');

        $validator
            ->scalar('status')
            ->maxLength('status', 20)
            ->notEmptyString('status')
            ->inList(
                'status',
                ['pending', 'approved', 'remanded', 'rejected', 'expired', 'revoked'],
                '申請ステータスが正しくありません。',
            );

        $validator
            ->scalar('rejection_reason')
            ->allowEmptyString('rejection_reason');

        $validator
            ->allowEmptyString('reviewer_user_id');

        $validator
            ->dateTime('reviewed')
            ->allowEmptyDateTime('reviewed');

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
        $rules->add($rules->existsIn(['qualification_id'], 'Qualifications'), ['errorField' => 'qualification_id']);
        $rules->add($rules->existsIn(['reviewer_user_id'], 'ReviewerUsers'), ['errorField' => 'reviewer_user_id']);

        return $rules;
    }
}
