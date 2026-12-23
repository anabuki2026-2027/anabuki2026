<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * FacilityConditionTagsFixture
 */
class FacilityConditionTagsFixture extends TestFixture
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
                'condition_tag_id' => 1,
                'created' => '2026-12-23 00:57:26',
            ],
        ];
        parent::init();
    }
}
