<?php
declare(strict_types=1);

/*
 * 【このファイルは？】
 * login_audit_logs（ログイン監査ログ）テーブルの1件分を表す Entity です。
 * この1件はログイン・ログアウトの記録です。
 *
 * 【担当】B チーム
 * 【くわしく】docs/FILES.md
 */

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * LoginAuditLog Entity
 *
 * @property int $id
 * @property int|null $user_id
 * @property string $attempted_email
 * @property string $ip_address
 * @property string $status
 * @property \Cake\I18n\DateTime|null $created
 *
 * @property \App\Model\Entity\User $user
 */
class LoginAuditLog extends Entity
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
        'attempted_email' => true,
        'ip_address' => true,
        'status' => true,
        'created' => true,
        'user' => true,
    ];
}
