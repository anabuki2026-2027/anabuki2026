<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * PasswordResetTokensFixture
 */
class PasswordResetTokensFixture extends TestFixture
{
    /**
     * Init method
     *
     * @return void
     */
    public function init(): void
    {
        $this->records = [
            [
                'id' => 1,
                'user_id' => 1,
                'token_hash' => '',
                'expires' => '2026-12-23 00:58:28',
                'used' => '2026-12-23 00:58:28',
                'created' => '2026-12-23 00:58:28',
            ],
        ];
        parent::init();
    }
}
