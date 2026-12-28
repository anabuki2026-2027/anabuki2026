<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * AiUsageLogsFixture
 */
class AiUsageLogsFixture extends TestFixture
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
                'ai_conversation_id' => 1,
                'model_name' => 'Lorem ipsum dolor sit amet',
                'prompt_tokens' => 0,
                'completion_tokens' => 0,
                'response_time_ms' => 0,
                'status_code' => 200,
                'created' => '2026-12-23 00:54:12',
            ],
        ];
        parent::init();
    }
}
