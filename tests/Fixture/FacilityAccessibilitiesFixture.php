<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * FacilityAccessibilitiesFixture
 */
class FacilityAccessibilitiesFixture extends TestFixture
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
                'wheelchair_toilet' => 'Lorem ipsum dolor ',
                'elevator' => 'Lorem ipsum dolor ',
                'assistance_dog_info' => 'Lorem ipsum dolor ',
                'confirmed_date' => '2026-12-23',
                'confirmed_by_user_id' => 1,
                'created' => '2026-12-23 00:57:10',
                'modified' => '2026-12-23 00:57:10',
            ],
        ];
        parent::init();
    }
}
