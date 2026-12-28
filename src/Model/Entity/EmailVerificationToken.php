<?php
declare(strict_types=1);

/*
 * 【このファイルは？】
 * email_verification_tokens（仮登録・メール確認トークン）テーブルの1件分を表す Entity です。
 * この1件は仮登録時のメール確認用トークンです。
 *
 * 【担当】B チーム
 * 【くわしく】docs/FILES.md
 */

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * EmailVerificationToken Entity
 *
 * @property int $id
 * @property int $user_id
 * @property string $token_hash
 * @property \Cake\I18n\DateTime $expires
 * @property \Cake\I18n\DateTime|null $verified
 * @property \Cake\I18n\DateTime|null $created
 *
 * @property \App\Model\Entity\User $user
 */
class EmailVerificationToken extends Entity
{
    /**
     * Fields that can be mass assigned using newEntity() or patchEntity().
     *
     * Note that when '*' is set to true, this allows all unspecified fields to
     * be mass assigned. For security purposes, it is advised to set '*' to false
     * (or remove it), and explicitly make individual fields accessible as needed.
     *
     * @var array<string, bool>
     */
    protected array $_accessible = [
        'user_id' => true,
        'token_hash' => true,
        'expires' => true,
        'verified' => true,
        'created' => true,
        'user' => true,
    ];
}
