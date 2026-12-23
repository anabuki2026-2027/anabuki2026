<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * FacilitiesFixture
 */
class FacilitiesFixture extends TestFixture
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
                'facility_code' => 'Lorem ipsum dolor sit amet',
                'facility_name' => 'Lorem ipsum dolor sit amet',
                'facility_category_id' => 1,
                'description' => 'Lorem ipsum dolor sit amet',
                'phone_number' => 'Lorem ipsum dolor ',
                'budget' => 'Lorem ipsum dolor sit amet',
                'is_all_year_open' => 1,
                'status' => 'Lorem ipsum dolor ',
                'reopen_date' => '2026-12-23',
                'created' => '2026-12-23 00:57:01',
                'modified' => '2026-12-23 00:57:01',
            ],
        ];
        parent::init();
    }
}
