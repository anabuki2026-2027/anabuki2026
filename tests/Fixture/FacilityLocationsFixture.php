<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * FacilityLocationsFixture
 */
class FacilityLocationsFixture extends TestFixture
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
                'region_id' => 1,
                'prefecture' => 'Lorem ip',
                'city' => 'Lorem ipsum dolor sit amet',
                'address_detail' => 'Lorem ipsum dolor sit amet',
                'station_name' => 'Lorem ipsum dolor sit amet',
                'walk_minutes' => 1,
                'access_text' => 'Lorem ipsum dolor sit amet',
                'latitude' => 1.5,
                'longitude' => 1.5,
                'is_coordinates_missing' => 1,
                'created' => '2026-12-23 00:57:37',
                'modified' => '2026-12-23 00:57:37',
            ],
        ];
        parent::init();
    }
}
