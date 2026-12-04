<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

class EmailVerificationToken extends Entity
{
    protected array $_accessible = [
        'user_id' => true,
        'token_hash' => true,
        'expires' => true,
        '*' => false,
    ];

    protected array $_hidden = [
        'token_hash',
    ];
}
