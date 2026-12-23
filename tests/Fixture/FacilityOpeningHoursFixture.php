<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * FacilityOpeningHoursFixture
 */
class FacilityOpeningHoursFixture extends TestFixture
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
                'day_of_week' => 1,
                'open_time' => '00:57:51',
                'close_time' => '00:57:51',
                'is_closed' => 1,
                'is_unconfirmed' => 1,
                'created' => '2026-12-23 00:57:51',
                'modified' => '2026-12-23 00:57:51',
            ],
        ];
        parent::init();
    }
}
