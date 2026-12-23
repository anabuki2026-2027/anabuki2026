<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * ReviewReportsFixture
 */
class ReviewReportsFixture extends TestFixture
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
                'review_id' => 1,
                'expert_evaluation_id' => 1,
                'reporter_identifier' => 'Lorem ipsum dolor sit amet',
                'reason_type' => 'Lorem ipsum dolor sit amet',
                'reason_detail' => 'Lorem ipsum dolor sit amet, aliquet feugiat. Convallis morbi fringilla gravida, phasellus feugiat dapibus velit nunc, pulvinar eget sollicitudin venenatis cum nullam, vivamus ut a sed, mollitia lectus. Nulla vestibulum massa neque ut et, id hendrerit sit, feugiat in taciti enim proin nibh, tempor dignissim, rhoncus duis vestibulum nunc mattis convallis.',
                'status' => 'Lorem ipsum dolor ',
                'created' => '2026-12-23 00:59:46',
                'modified' => '2026-12-23 00:59:46',
            ],
        ];
        parent::init();
    }
}
