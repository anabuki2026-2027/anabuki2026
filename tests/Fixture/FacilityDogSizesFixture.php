<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * FacilityDogSizesFixture
 */
class FacilityDogSizesFixture extends TestFixture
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
                'dog_size_id' => 1,
                'is_allowed' => 1,
                'notes' => 'Lorem ipsum dolor sit amet',
                'created' => '2026-12-23 00:57:30',
                'modified' => '2026-12-23 00:57:30',
            ],
        ];
        parent::init();
    }
}
