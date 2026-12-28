<?php
declare(strict_types=1);

/*
 * 【このファイルは？】
 * ai_messages（AI発言履歴）テーブルをあつかう Table クラスです。
 * 会話の中の1発言（利用者の質問やAIの回答）の検索・保存や入力チェックを行います。
 *
 * 【担当】B チーム
 * 【くわしく】docs/FILES.md
 */

namespace App\Model\Table;

use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * AiMessages Model
 *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class AiMessagesTable extends Table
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

        $this->setTable('ai_messages');
        $this->setDisplayField('sender_type');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp', [
            'events' => [
                'Model.beforeSave' => [
                    'created' => 'new',
                ],
            ],
        ]);

        $this->belongsTo('AiConversations', [
            'foreignKey' => 'ai_conversation_id',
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
            ->notEmptyString('ai_conversation_id');

        $validator
            ->scalar('sender_type')
            ->maxLength('sender_type', 20)
            ->requirePresence('sender_type', 'create')
            ->notEmptyString('sender_type');

        $validator
            ->scalar('message_text')
            ->requirePresence('message_text', 'create')
            ->notEmptyString('message_text');

        $validator
            ->scalar('extracted_params')
            ->maxLength('extracted_params', 4294967295)
            ->allowEmptyString('extracted_params');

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
            $rules->existsIn(['ai_conversation_id'], 'AiConversations'),
            ['errorField' => 'ai_conversation_id'],
        );

        return $rules;
    }
}
