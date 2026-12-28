<?php
declare(strict_types=1);

/*
 * 【このファイルは？】
 * expert_evaluations（専門家評価）テーブルをあつかう Table クラスです。
 * 専門家による評価点やコメントの検索・保存や入力チェックを行います。
 *
 * 【担当】B チーム
 * 【くわしく】docs/FILES.md
 */

namespace App\Model\Table;

use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * ExpertEvaluations Model
 *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class ExpertEvaluationsTable extends Table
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

        $this->setTable('expert_evaluations');
        $this->setDisplayField('status');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');

        $this->belongsTo('Facilities', [
            'foreignKey' => 'facility_id',
            'joinType' => 'INNER',
        ]);
        $this->belongsTo('Users', [
            'foreignKey' => 'user_id',
            'joinType' => 'INNER',
        ]);
        $this->hasMany('ReviewReports', [
            'foreignKey' => 'expert_evaluation_id',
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
            ->notEmptyString('facility_id');

        $validator
            ->notEmptyString('user_id');

        $validator
            ->decimal('rating_safety')
            ->requirePresence('rating_safety', 'create', '安全性の評価は必須です。')
            ->notEmptyString('rating_safety', '安全性の評価を入力してください。')
            ->range('rating_safety', [1.0, 5.0], '安全性の評価は1.0〜5.0で入力してください。');

        $validator
            ->decimal('rating_comfort')
            ->requirePresence('rating_comfort', 'create', '快適性の評価は必須です。')
            ->notEmptyString('rating_comfort', '快適性の評価を入力してください。')
            ->range('rating_comfort', [1.0, 5.0], '快適性の評価は1.0〜5.0で入力してください。');

        $validator
            ->decimal('rating_cleanliness')
            ->requirePresence('rating_cleanliness', 'create', '清潔さの評価は必須です。')
            ->notEmptyString('rating_cleanliness', '清潔さの評価を入力してください。')
            ->range('rating_cleanliness', [1.0, 5.0], '清潔さの評価は1.0〜5.0で入力してください。');

        $validator
            ->decimal('rating_equipment')
            ->requirePresence('rating_equipment', 'create', '設備の評価は必須です。')
            ->notEmptyString('rating_equipment', '設備の評価を入力してください。')
            ->range('rating_equipment', [1.0, 5.0], '設備の評価は1.0〜5.0で入力してください。');

        $validator
            ->decimal('rating_service')
            ->requirePresence('rating_service', 'create', '対応の評価は必須です。')
            ->notEmptyString('rating_service', '対応の評価を入力してください。')
            ->range('rating_service', [1.0, 5.0], '対応の評価は1.0〜5.0で入力してください。');

        $validator
            ->scalar('comment')
            ->allowEmptyString('comment');

        $validator
            ->scalar('certification_snapshot')
            ->maxLength('certification_snapshot', 100)
            ->allowEmptyString('certification_snapshot');

        $validator
            ->scalar('status')
            ->maxLength('status', 20)
            ->notEmptyString('status')
            ->inList('status', ['published', 'under_review', 'private', 'deleted'], '専門家評価の状態が正しくありません。');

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
        $rules->add($rules->existsIn(['facility_id'], 'Facilities'), ['errorField' => 'facility_id']);
        $rules->add($rules->existsIn(['user_id'], 'Users'), ['errorField' => 'user_id']);

        return $rules;
    }
}
