<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * EmailVerificationTokens Model
 *
 * @property \App\Model\Table\UsersTable&\Cake\ORM\Association\BelongsTo $Users
 * @method \App\Model\Entity\EmailVerificationToken newEmptyEntity()
 * @method \App\Model\Entity\EmailVerificationToken newEntity(array $data, array $options = [])
 * @method array<\App\Model\Entity\EmailVerificationToken> newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\EmailVerificationToken get(mixed $primaryKey, array|string $finder = 'all', \Psr\SimpleCache\CacheInterface|string|null $cache = null, \Closure|string|null $cacheKey = null, mixed ...$args)
 * @method \App\Model\Entity\EmailVerificationToken findOrCreate($search, ?callable $callback = null, array $options = [])
 * @method \App\Model\Entity\EmailVerificationToken patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method array<\App\Model\Entity\EmailVerificationToken> patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\EmailVerificationToken|false save(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method \App\Model\Entity\EmailVerificationToken saveOrFail(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method iterable<\App\Model\Entity\EmailVerificationToken>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\EmailVerificationToken>|false saveMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\EmailVerificationToken>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\EmailVerificationToken> saveManyOrFail(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\EmailVerificationToken>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\EmailVerificationToken>|false deleteMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\EmailVerificationToken>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\EmailVerificationToken> deleteManyOrFail(iterable $entities, array $options = [])
 * *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class EmailVerificationTokensTable extends Table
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

        $this->setTable('email_verification_tokens');
        $this->setDisplayField('id');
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
            ->scalar('token_hash')
            ->maxLength('token_hash', 64)
            ->requirePresence('token_hash', 'create')
            ->notEmptyString('token_hash')
            ->add('token_hash', 'unique', ['rule' => 'validateUnique', 'provider' => 'table']);

        $validator
            ->dateTime('expires')
            ->requirePresence('expires', 'create')
            ->notEmptyDateTime('expires');

        $validator
            ->dateTime('verified')
            ->allowEmptyDateTime('verified');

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
        $rules->add($rules->isUnique(['token_hash']), ['errorField' => 'token_hash']);
        $rules->add($rules->existsIn(['user_id'], 'Users'), ['errorField' => 'user_id']);

        return $rules;
    }
}
