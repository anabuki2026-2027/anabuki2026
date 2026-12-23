<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * FavoritesFixture
 */
class FavoritesFixture extends TestFixture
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
                'user_id' => 1,
                'visitor_key' => 'Lorem ipsum dolor sit amet',
                'facility_id' => 1,
                'created' => '2026-12-23 00:58:19',
            ],
        ];
        parent::init();
    }
}
