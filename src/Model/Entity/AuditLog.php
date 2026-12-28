<?php
declare(strict_types=1);

/*
 * 【このファイルは？】
 * audit_logs（運営変更履歴・監査ログ）テーブルの1件分を表す Entity です。
 * この1件は運営が行ったデータ変更の履歴です。
 *
 * 【担当】B チーム
 * 【くわしく】docs/FILES.md
 */

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * AuditLog Entity
 *
 * @property int $id
 * @property int $user_id
 * @property string $target_table
 * @property int $target_id
 * @property string $action_type
 * @property string $reason
 * @property string|null $before_values
 * @property string|null $after_values
 * @property \Cake\I18n\DateTime|null $created
 *
 * @property \App\Model\Entity\User $user
 */
class AuditLog extends Entity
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
        'target_table' => true,
        'target_id' => true,
        'action_type' => true,
        'reason' => true,
        'before_values' => true,
        'after_values' => true,
        'created' => true,
        'user' => true,
    ];
}
