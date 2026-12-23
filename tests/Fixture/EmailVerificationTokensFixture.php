<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * EmailVerificationTokensFixture
 */
class EmailVerificationTokensFixture extends TestFixture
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
                'expires' => '2026-12-23 00:56:42',
                'verified' => '2026-12-23 00:56:42',
                'created' => '2026-12-23 00:56:42',
            ],
        ];
        parent::init();
    }
}
