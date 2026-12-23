<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * QualificationsFixture
 */
class QualificationsFixture extends TestFixture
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
                'grade' => 'Lorem ipsum dolor sit amet',
                'display_order' => 1,
                'is_active' => 1,
                'created' => '2026-12-23 00:58:33',
                'modified' => '2026-12-23 00:58:33',
            ],
        ];
        parent::init();
    }
}
