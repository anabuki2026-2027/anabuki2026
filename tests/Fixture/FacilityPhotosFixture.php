<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * FacilityPhotosFixture
 */
class FacilityPhotosFixture extends TestFixture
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
                'image_path' => 'Lorem ipsum dolor sit amet',
                'is_main' => 1,
                'display_order' => 1,
                'rights_confirmed' => 1,
                'created' => '2026-12-23 00:58:02',
                'modified' => '2026-12-23 00:58:02',
            ],
        ];
        parent::init();
    }
}
