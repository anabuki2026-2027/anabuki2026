<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * RegionsFixture
 */
class RegionsFixture extends TestFixture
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
                'parent_id' => 1,
                'name' => 'Lorem ipsum dolor sit amet',
                'region_code' => 'Lorem ipsum dolor ',
                'level' => 1,
                'display_order' => 1,
                'created' => '2026-12-23 00:59:37',
                'modified' => '2026-12-23 00:59:37',
            ],
        ];
        parent::init();
    }
}
