<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * AiMessages Model
 *
 * @property \App\Model\Table\AiConversationsTable&\Cake\ORM\Association\BelongsTo $AiConversations
 * @method \App\Model\Entity\AiMessage newEmptyEntity()
 * @method \App\Model\Entity\AiMessage newEntity(array $data, array $options = [])
 * @method array<\App\Model\Entity\AiMessage> newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\AiMessage get(mixed $primaryKey, array|string $finder = 'all', \Psr\SimpleCache\CacheInterface|string|null $cache = null, \Closure|string|null $cacheKey = null, mixed ...$args)
 * @method \App\Model\Entity\AiMessage findOrCreate($search, ?callable $callback = null, array $options = [])
 * @method \App\Model\Entity\AiMessage patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method array<\App\Model\Entity\AiMessage> patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\AiMessage|false save(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method \App\Model\Entity\AiMessage saveOrFail(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method iterable<\App\Model\Entity\AiMessage>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\AiMessage>|false saveMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\AiMessage>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\AiMessage> saveManyOrFail(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\AiMessage>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\AiMessage>|false deleteMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\AiMessage>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\AiMessage> deleteManyOrFail(iterable $entities, array $options = [])
 * *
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
        $rules->add($rules->existsIn(['ai_conversation_id'], 'AiConversations'), ['errorField' => 'ai_conversation_id']);

        return $rules;
    }
}
