<?php
declare(strict_types=1);

/*
 * 【このファイルは？】
 * ai_usage_logs（AI利用・トークン監査ログ）テーブルの1件分を表す Entity です。
 * この1件はAI利用時のトークン数・応答時間などの監査記録です。
 *
 * 【担当】B チーム
 * 【くわしく】docs/FILES.md
 */

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * AiUsageLog Entity
 *
 * @property int $id
 * @property int|null $ai_conversation_id
 * @property string|null $model_name
 * @property int $prompt_tokens
 * @property int $completion_tokens
 * @property int $response_time_ms
 * @property int $status_code
 * @property \Cake\I18n\DateTime|null $created
 *
 * @property \App\Model\Entity\AiConversation $ai_conversation
 */
class AiUsageLog extends Entity
{
    /**
     * @var array<string, bool>
     */
    protected array $_accessible = [
        'ai_conversation_id' => true,
        'model_name' => true,
        'prompt_tokens' => true,
        'completion_tokens' => true,
        'response_time_ms' => true,
        'status_code' => true,
        'created' => true,
        'ai_conversation' => true,
    ];
}
