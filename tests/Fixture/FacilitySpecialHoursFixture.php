<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * FacilitySpecialHoursFixture
 */
class FacilitySpecialHoursFixture extends TestFixture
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
                'target_date' => '2026-12-23',
                'open_time' => '00:58:08',
                'close_time' => '00:58:08',
                'is_closed' => 1,
                'note' => 'Lorem ipsum dolor sit amet',
                'created' => '2026-12-23 00:58:08',
                'modified' => '2026-12-23 00:58:08',
            ],
        ];
        parent::init();
    }
}
