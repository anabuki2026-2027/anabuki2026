<?php
declare(strict_types=1);

/*
 * 【このファイルは？】
 * ai_conversations（AI会話ヘッダー）テーブルの1件分を表す Entity です。
 * この1件はAI相談の会話単位（セッションごとのタイトルなど）です。
 *
 * 【担当】B チーム
 * 【くわしく】docs/FILES.md
 */

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * AiConversation Entity
 *
 * @property int $id
 * @property int|null $user_id
 * @property string|null $session_key
 * @property string|null $title
 * @property \Cake\I18n\DateTime|null $created
 * @property \Cake\I18n\DateTime|null $modified
 *
 * @property \App\Model\Entity\User $user
 * @property \App\Model\Entity\AiMessage[] $ai_messages
 * @property \App\Model\Entity\AiUsageLog[] $ai_usage_logs
 */
class AiConversation extends Entity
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
        'session_key' => true,
        'title' => true,
        'created' => true,
        'modified' => true,
        'user' => true,
        'ai_messages' => true,
        'ai_usage_logs' => true,
    ];
}
