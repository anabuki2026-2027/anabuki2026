<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * ExpertApplicationsFixture
 */
class ExpertApplicationsFixture extends TestFixture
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
                'qualification_id' => 1,
                'certificate_number' => 'Lorem ipsum dolor sit amet',
                'expires_on' => '2026-12-23',
                'status' => 'Lorem ipsum dolor ',
                'rejection_reason' => 'Lorem ipsum dolor sit amet, aliquet feugiat. Convallis morbi fringilla gravida, phasellus feugiat dapibus velit nunc, pulvinar eget sollicitudin venenatis cum nullam, vivamus ut a sed, mollitia lectus. Nulla vestibulum massa neque ut et, id hendrerit sit, feugiat in taciti enim proin nibh, tempor dignissim, rhoncus duis vestibulum nunc mattis convallis.',
                'reviewer_user_id' => 1,
                'reviewed' => '2026-12-23 00:56:49',
                'created' => '2026-12-23 00:56:49',
                'modified' => '2026-12-23 00:56:49',
            ],
        ];
        parent::init();
    }
}
