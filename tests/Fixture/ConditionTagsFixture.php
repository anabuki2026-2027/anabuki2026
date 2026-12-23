<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * ConditionTagsFixture
 */
class ConditionTagsFixture extends TestFixture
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
                'code' => 'Lorem ipsum dolor sit amet',
                'name' => 'Lorem ipsum dolor sit amet',
                'category' => 'Lorem ipsum dolor sit amet',
                'display_order' => 1,
                'is_active' => 1,
                'created' => '2026-12-23 00:56:14',
                'modified' => '2026-12-23 00:56:14',
            ],
        ];
        parent::init();
    }
}
