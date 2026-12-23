<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * ReportActionHistoriesFixture
 */
class ReportActionHistoriesFixture extends TestFixture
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
                'review_report_id' => 1,
                'user_id' => 1,
                'action_type' => 'Lorem ipsum dolor sit amet',
                'judgment_reason' => 'Lorem ipsum dolor sit amet, aliquet feugiat. Convallis morbi fringilla gravida, phasellus feugiat dapibus velit nunc, pulvinar eget sollicitudin venenatis cum nullam, vivamus ut a sed, mollitia lectus. Nulla vestibulum massa neque ut et, id hendrerit sit, feugiat in taciti enim proin nibh, tempor dignissim, rhoncus duis vestibulum nunc mattis convallis.',
                'previous_status' => 'Lorem ipsum dolor ',
                'new_status' => 'Lorem ipsum dolor ',
                'created' => '2026-12-23 00:59:41',
            ],
        ];
        parent::init();
    }
}
