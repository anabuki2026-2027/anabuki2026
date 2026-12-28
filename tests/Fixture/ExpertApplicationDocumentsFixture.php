<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * ExpertApplicationDocumentsFixture
 */
class ExpertApplicationDocumentsFixture extends TestFixture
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
                'expert_application_id' => 1,
                'file_path' => 'documents/sample.pdf',
                'file_type' => 'application/pdf',
                'file_name' => 'sample.pdf',
                'display_order' => 0,
                'created' => '2026-12-23 00:54:12',
            ],
        ];
        parent::init();
    }
}
