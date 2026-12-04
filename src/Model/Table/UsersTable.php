<?php
declare(strict_types=1);

/*
 * 【このファイルは？】
 * users テーブル（会員・運営統合テーブル）全体をあつかうファイル。
 * 会員の入力チェック・重複チェックと、認証まわりの各テーブルとのつながりを書く。
 *
 * 【担当】B チーム
 * 【くわしく】docs/FILES.md
 */

namespace App\Model\Table;

use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * users（会員・運営統合テーブル）
 *
 * @property \App\Model\Table\EmailVerificationTokensTable&\Cake\ORM\Association\HasMany $EmailVerificationTokens
 * @property \App\Model\Table\PasswordResetTokensTable&\Cake\ORM\Association\HasMany $PasswordResetTokens
 * @property \App\Model\Table\LoginAuditLogsTable&\Cake\ORM\Association\HasMany $LoginAuditLogs
 */
class UsersTable extends Table
{
    /**
     * テーブル名・表示項目・関連テーブルを設定する。
     *
     * @param array<string, mixed> $config 設定
     * @return void
     */
    public function initialize(array $config): void
    {
        parent::initialize($config);

        $this->setTable('users');
        $this->setDisplayField('email');
        $this->setPrimaryKey('id');
        $this->addBehavior('Timestamp'); // created / modified

        // users.id -> 各テーブルの user_id（1対多）
        $this->hasMany('EmailVerificationTokens', [
            'foreignKey' => 'user_id',
            'dependent' => true, // DB側: ON DELETE CASCADE
        ]);
        $this->hasMany('PasswordResetTokens', [
            'foreignKey' => 'user_id',
            'dependent' => true, // DB側: ON DELETE CASCADE
        ]);
        $this->hasMany('LoginAuditLogs', [
            'foreignKey' => 'user_id',
            'dependent' => false, // DB側: ON DELETE SET NULL（履歴を保持）
        ]);
    }

    /**
     * 入力チェックのルールを定義する。
     *
     * @param \Cake\Validation\Validator $validator バリデータ
     * @return \Cake\Validation\Validator
     */
    public function validationDefault(Validator $validator): Validator
    {
        $validator
            ->scalar('public_user_id')
            ->maxLength('public_user_id', 36)
            ->uuid('public_user_id')
            ->requirePresence('public_user_id', 'create')
            ->notEmptyString('public_user_id');

        $validator
            ->scalar('email')
            ->maxLength('email', 255)
            ->email('email')
            ->requirePresence('email', 'create')
            ->notEmptyString('email');

        $validator
            ->scalar('password')
            ->maxLength('password', 255)
            ->requirePresence('password', 'create')
            ->notEmptyString('password');

        $validator
            ->scalar('role')
            ->maxLength('role', 20)
            ->inList('role', ['general', 'expert', 'facility_manager', 'admin'])
            ->notEmptyString('role');

        $validator
            ->scalar('status')
            ->maxLength('status', 20)
            ->inList('status', ['pending', 'active', 'suspended', 'withdrawn'])
            ->notEmptyString('status');

        $validator
            ->dateTime('terms_agreed_at')
            ->requirePresence('terms_agreed_at', 'create')
            ->notEmptyDateTime('terms_agreed_at');

        $validator
            ->scalar('terms_version')
            ->maxLength('terms_version', 20)
            ->requirePresence('terms_version', 'create')
            ->notEmptyString('terms_version');

        $validator
            ->dateTime('created')
            ->allowEmptyDateTime('created');

        $validator
            ->dateTime('modified')
            ->allowEmptyDateTime('modified');

        return $validator;
    }

    /**
     * 保存前のチェック（会員ID・メールアドレスの重複禁止）を定義する。
     *
     * @param \Cake\ORM\RulesChecker $rules ルールチェッカー
     * @return \Cake\ORM\RulesChecker
     */
    public function buildRules(RulesChecker $rules): RulesChecker
    {
        $rules->add($rules->isUnique(['public_user_id']), ['errorField' => 'public_user_id']);
        $rules->add($rules->isUnique(['email']), ['errorField' => 'email']);

        return $rules;
    }
}
