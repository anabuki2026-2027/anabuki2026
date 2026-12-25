<?php
/*
 * 【このファイルは？】
 * ai_usage_logs（AI利用・トークン監査ログ）テーブルをあつかう Table クラスです。
 * AI応答のトークン数や応答時間などの記録・検索を行います。
 *
 * 【担当】B チーム
 * 【くわしく】docs/FILES.md
 */
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * AiUsageLogs Model
 *
 * @property \App\Model\Table\AiConversationsTable&\Cake\ORM\Association\BelongsTo $AiConversations
 * @method \App\Model\Entity\AiUsageLog newEmptyEntity()
 * @method \App\Model\Entity\AiUsageLog newEntity(array $data, array $options = [])
 * @method array<\App\Model\Entity\AiUsageLog> newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\AiUsageLog get(mixed $primaryKey, array|string $finder = 'all', \Psr\SimpleCache\CacheInterface|string|null $cache = null, \Closure|string|null $cacheKey = null, mixed ...$args)
 * @method \App\Model\Entity\AiUsageLog findOrCreate($search, ?callable $callback = null, array $options = [])
 * @method \App\Model\Entity\AiUsageLog patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method array<\App\Model\Entity\AiUsageLog> patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\AiUsageLog|false save(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method \App\Model\Entity\AiUsageLog saveOrFail(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class AiUsageLogsTable extends Table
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

        $this->setTable('ai_usage_logs');
        $this->setDisplayField('model_name');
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
            ->allowEmptyString('ai_conversation_id');

        $validator
            ->scalar('model_name')
            ->maxLength('model_name', 100, 'モデル名は100文字以内で入力してください。')
            ->allowEmptyString('model_name');

        $validator
            ->integer('prompt_tokens', 'プロンプトトークン数は数値で入力してください。')
            ->notEmptyString('prompt_tokens');

        $validator
            ->integer('completion_tokens', '応答トークン数は数値で入力してください。')
            ->notEmptyString('completion_tokens');

        $validator
            ->integer('response_time_ms', '応答時間は数値で入力してください。')
            ->notEmptyString('response_time_ms');

        $validator
            ->integer('status_code', 'HTTPステータスコードは数値で入力してください。')
            ->notEmptyString('status_code');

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
        $rules->add($rules->existsIn(['ai_conversation_id'], 'AiConversations'), ['errorField' => 'ai_conversation_id']);

        return $rules;
    }
}
