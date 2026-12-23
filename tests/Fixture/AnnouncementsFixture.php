<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * AnnouncementsFixture
 */
class AnnouncementsFixture extends TestFixture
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
                'title' => 'Lorem ipsum dolor sit amet',
                'content' => 'Lorem ipsum dolor sit amet, aliquet feugiat. Convallis morbi fringilla gravida, phasellus feugiat dapibus velit nunc, pulvinar eget sollicitudin venenatis cum nullam, vivamus ut a sed, mollitia lectus. Nulla vestibulum massa neque ut et, id hendrerit sit, feugiat in taciti enim proin nibh, tempor dignissim, rhoncus duis vestibulum nunc mattis convallis.',
                'target_audience' => 'Lorem ipsum dolor sit amet',
                'publish_start' => '2026-12-23 00:55:54',
                'publish_end' => '2026-12-23 00:55:54',
                'is_important' => 1,
                'status' => 'Lorem ipsum dolor ',
                'created_by_user_id' => 1,
                'created' => '2026-12-23 00:55:54',
                'modified' => '2026-12-23 00:55:54',
            ],
        ];
        parent::init();
    }
}
