<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * DogBreedsFixture
 */
class DogBreedsFixture extends TestFixture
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
                'is_active' => 1,
                'created' => '2026-12-23 00:56:20',
                'modified' => '2026-12-23 00:56:20',
            ],
        ];
        parent::init();
    }
}
