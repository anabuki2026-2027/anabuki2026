<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * @property int $id
 * @property int $user_id
 * @property string $token_hash
 * @property \Cake\I18n\DateTime $expires
 * @property \Cake\I18n\DateTime|null $used
 * @property \Cake\I18n\DateTime|null $created
 * @property \App\Model\Entity\User $user
 */
class PasswordResetToken extends Entity
{
    protected array $_accessible = [
        'user_id' => true,
        'token_hash' => true,
        'expires' => true,
        'used' => false,
        'created' => false,
        'user' => false,
        'id' => false,
    ];

    protected array $_hidden = ['token_hash'];
}
