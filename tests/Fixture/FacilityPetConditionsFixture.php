<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * FacilityPetConditionsFixture
 */
class FacilityPetConditionsFixture extends TestFixture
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
                'available_area' => 'Lorem ipsum dolor sit amet',
                'lead_rule' => 'Lorem ipsum dolor sit amet',
                'facility_rules' => 'Lorem ipsum dolor sit amet',
                'notes' => 'Lorem ipsum dolor sit amet',
                'status' => 'Lorem ipsum dolor ',
                'last_confirmed' => '2026-12-23 00:57:56',
                'created' => '2026-12-23 00:57:56',
                'modified' => '2026-12-23 00:57:56',
            ],
        ];
        parent::init();
    }
}
