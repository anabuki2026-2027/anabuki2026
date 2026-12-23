<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * ExpertEvaluationsFixture
 */
class ExpertEvaluationsFixture extends TestFixture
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
                'facility_id' => 1,
                'user_id' => 1,
                'rating_safety' => 1.5,
                'rating_comfort' => 1.5,
                'rating_cleanliness' => 1.5,
                'rating_equipment' => 1.5,
                'rating_service' => 1.5,
                'comment' => 'Lorem ipsum dolor sit amet, aliquet feugiat. Convallis morbi fringilla gravida, phasellus feugiat dapibus velit nunc, pulvinar eget sollicitudin venenatis cum nullam, vivamus ut a sed, mollitia lectus. Nulla vestibulum massa neque ut et, id hendrerit sit, feugiat in taciti enim proin nibh, tempor dignissim, rhoncus duis vestibulum nunc mattis convallis.',
                'certification_snapshot' => 'Lorem ipsum dolor sit amet',
                'status' => 'Lorem ipsum dolor ',
                'created' => '2026-12-23 00:56:53',
                'modified' => '2026-12-23 00:56:53',
            ],
        ];
        parent::init();
    }
}
