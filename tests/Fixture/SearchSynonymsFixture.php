<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * SearchSynonymsFixture
 */
class SearchSynonymsFixture extends TestFixture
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
                'keyword' => 'Lorem ipsum dolor sit amet',
                'normalized_code' => 'Lorem ipsum dolor sit amet',
                'category_type' => 'Lorem ipsum dolor sit amet',
                'created' => '2026-12-23 01:00:03',
                'modified' => '2026-12-23 01:00:03',
            ],
        ];
        parent::init();
    }
}
