<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * QuizAnswersFixture
 */
class QuizAnswersFixture extends TestFixture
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
                'quiz_attempt_id' => 1,
                'quiz_question_id' => 1,
                'selected_option_id' => 1,
                'is_correct' => 1,
                'created' => '2026-12-23 00:58:48',
            ],
        ];
        parent::init();
    }
}
