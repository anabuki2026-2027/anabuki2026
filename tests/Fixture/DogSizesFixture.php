<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * DogSizesFixture
 */
class DogSizesFixture extends TestFixture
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
                'size_code' => 'Lorem ip',
                'name' => 'Lorem ipsum dolor sit amet',
                'display_order' => 1,
                'created' => '2026-12-23 00:56:29',
                'modified' => '2026-12-23 00:56:29',
            ],
        ];
        parent::init();
    }
}
