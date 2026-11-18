<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * password_reset_tokens（パスワード再設定トークン）
 *
 * @property \App\Model\Table\UsersTable&\Cake\ORM\Association\BelongsTo $Users
 */
class PasswordResetTokensTable extends Table
{
    public function initialize(array $config): void
    {
        parent::initialize($config);

        $this->setTable('password_reset_tokens');
        $this->setDisplayField('id');
        $this->setPrimaryKey('id');
        $this->addBehavior('Timestamp', [
            'events' => [
                'Model.beforeSave' => ['created' => 'new'],
            ],
        ]); // このテーブルには modified 列がない

        $this->belongsTo('Users', [
            'foreignKey' => 'user_id',
            'joinType' => 'INNER',
        ]);
    }

    public function validationDefault(Validator $validator): Validator
    {
        $validator
            ->integer('user_id')
            ->requirePresence('user_id', 'create')
            ->notEmptyString('user_id');

        $validator
            ->scalar('token_hash')
            ->lengthBetween('token_hash', [64, 64])
            ->add('token_hash', 'sha256hex', [
                'rule' => static fn (string $value): bool => (bool)preg_match('/^[a-f0-9]{64}$/i', $value),
                'message' => 'SHA-256の16進数64文字で指定してください。',
            ])
            ->requirePresence('token_hash', 'create')
            ->notEmptyString('token_hash');

        $validator
            ->dateTime('expires')
            ->requirePresence('expires', 'create')
            ->notEmptyDateTime('expires');

        $validator
            ->dateTime('used')
            ->allowEmptyDateTime('used');

        $validator
            ->dateTime('created')
            ->allowEmptyDateTime('created');

        return $validator;
    }

    public function buildRules(RulesChecker $rules): RulesChecker
    {
        $rules->add($rules->isUnique(['token_hash']), ['errorField' => 'token_hash']);
        $rules->add($rules->existsIn(['user_id'], 'Users'), ['errorField' => 'user_id']);

        return $rules;
    }
}
