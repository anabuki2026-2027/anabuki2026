<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * DogProfilesFixture
 */
class DogProfilesFixture extends TestFixture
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
                'dog_name' => 'Lorem ipsum dolor sit amet',
                'dog_breed_id' => 1,
                'dog_size_id' => 1,
                'image_path' => 'Lorem ipsum dolor sit amet',
                'created' => '2026-12-23 00:56:24',
                'modified' => '2026-12-23 00:56:24',
            ],
        ];
        parent::init();
    }
}
