<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * FacilityCategoriesFixture
 */
class FacilityCategoriesFixture extends TestFixture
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
                'name' => 'Lorem ipsum dolor sit amet',
                'display_order' => 1,
                'created' => '2026-12-23 00:57:17',
                'modified' => '2026-12-23 00:57:17',
            ],
        ];
        parent::init();
    }
}
