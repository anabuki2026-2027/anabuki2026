<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query\SelectQuery;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * AiConversations Model
 *
 * @property \App\Model\Table\UsersTable&\Cake\ORM\Association\BelongsTo $Users
 * @property \App\Model\Table\AiMessagesTable&\Cake\ORM\Association\HasMany $AiMessages
 * @property \App\Model\Table\AiUsageLogsTable&\Cake\ORM\Association\HasMany $AiUsageLogs
 *
 * @method \App\Model\Entity\AiConversation newEmptyEntity()
 * @method \App\Model\Entity\AiConversation newEntity(array $data, array $options = [])
 * @method array<\App\Model\Entity\AiConversation> newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\AiConversation get(mixed $primaryKey, array|string $finder = 'all', \Psr\SimpleCache\CacheInterface|string|null $cache = null, \Closure|string|null $cacheKey = null, mixed ...$args)
 * @method \App\Model\Entity\AiConversation findOrCreate($search, ?callable $callback = null, array $options = [])
 * @method \App\Model\Entity\AiConversation patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method array<\App\Model\Entity\AiConversation> patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\AiConversation|false save(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method \App\Model\Entity\AiConversation saveOrFail(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method iterable<\App\Model\Entity\AiConversation>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\AiConversation>|false saveMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\AiConversation>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\AiConversation> saveManyOrFail(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\AiConversation>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\AiConversation>|false deleteMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\AiConversation>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\AiConversation> deleteManyOrFail(iterable $entities, array $options = [])
 *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class AiConversationsTable extends Table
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

        $this->setTable('ai_conversations');
        $this->setDisplayField('title');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');

        $this->belongsTo('Users', [
            'foreignKey' => 'user_id',
        ]);
        $this->hasMany('AiMessages', [
            'foreignKey' => 'ai_conversation_id',
        ]);
        $this->hasMany('AiUsageLogs', [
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
            ->allowEmptyString('user_id');

        $validator
            ->scalar('session_key')
            ->maxLength('session_key', 64)
            ->allowEmptyString('session_key');

        $validator
            ->scalar('title')
            ->maxLength('title', 100)
            ->allowEmptyString('title');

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
