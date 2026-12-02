<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

class EmailVerificationTokensTable extends Table
{
    /**
     * @param array<string, mixed> $config 設定情報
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
     * @param \Cake\Validation\Validator $validator バリデーター
     * @return \Cake\Validation\Validator
     */
    public function validationDefault(Validator $validator): Validator
    {
        $validator
            ->integer('user_id')
            ->requirePresence('user_id', 'create')
            ->notEmptyString('user_id');

        $validator
            ->requirePresence('token_hash', 'create')
            ->notEmptyString('token_hash')
            ->add('token_hash', 'sha256hex', [
                'rule' => static fn(mixed $value): bool => is_string($value)
                    && preg_match('/\A[0-9a-f]{64}\z/i', $value) === 1,
                'message' => 'SHA-256の16進数64文字で指定してください。',
            ]);

        $validator
            ->dateTime('expires')
            ->requirePresence('expires', 'create')
            ->notEmptyDateTime('expires');

        $validator
            ->dateTime('verified')
            ->allowEmptyDateTime('verified');

        $validator
            ->dateTime('created')
            ->allowEmptyDateTime('created');

        return $validator;
    }

    /**
     * @param \Cake\ORM\RulesChecker $rules ルールチェッカー
     * @return \Cake\ORM\RulesChecker
     */
    public function buildRules(RulesChecker $rules): RulesChecker
    {
        $rules->add($rules->isUnique(['token_hash']), [
            'errorField' => 'token_hash',
        ]);

        $rules->add($rules->existsIn(['user_id'], 'Users'), [
            'errorField' => 'user_id',
        ]);

        return $rules;
    }
}
