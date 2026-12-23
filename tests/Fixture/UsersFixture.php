<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * UsersFixture
 */
class UsersFixture extends TestFixture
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
                'public_user_id' => 'c006366e-05dd-4726-a575-55c937243aeb',
                'email' => 'Lorem ipsum dolor sit amet',
                'password' => 'Lorem ipsum dolor sit amet',
                'role' => 'Lorem ipsum dolor ',
                'status' => 'Lorem ipsum dolor ',
                'terms_agreed_at' => '2026-12-23 01:00:07',
                'terms_version' => 'Lorem ipsum dolor ',
                'created' => '2026-12-23 01:00:07',
                'modified' => '2026-12-23 01:00:07',
            ],
        ];
        parent::init();
    }
}
