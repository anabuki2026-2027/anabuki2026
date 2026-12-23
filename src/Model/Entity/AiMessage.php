<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * AiMessage Entity
 *
 * @property int $id
 * @property int $ai_conversation_id
 * @property string $sender_type
 * @property string $message_text
 * @property string|null $extracted_params
 * @property \Cake\I18n\DateTime|null $created
 *
 * @property \App\Model\Entity\AiConversation $ai_conversation
 */
class AiMessage extends Entity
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
        'ai_conversation_id' => true,
        'sender_type' => true,
        'message_text' => true,
        'extracted_params' => true,
        'created' => true,
        'ai_conversation' => true,
    ];
}
