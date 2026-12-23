<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * FacilityManagersFixture
 */
class FacilityManagersFixture extends TestFixture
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
                'facility_id' => 1,
                'user_id' => 1,
                'role_scope' => 'Lorem ipsum dolor sit amet',
                'created' => '2026-12-23 00:57:44',
                'modified' => '2026-12-23 00:57:44',
            ],
        ];
        parent::init();
    }
}
