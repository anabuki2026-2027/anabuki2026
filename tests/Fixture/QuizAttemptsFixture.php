<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * QuizAttemptsFixture
 */
class QuizAttemptsFixture extends TestFixture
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
                'score' => 1,
                'total_questions' => 1,
                'completed_at' => '2026-12-23 00:59:11',
                'created' => '2026-12-23 00:59:11',
            ],
        ];
        parent::init();
    }
}
