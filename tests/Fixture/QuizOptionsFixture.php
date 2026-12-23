<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * QuizOptionsFixture
 */
class QuizOptionsFixture extends TestFixture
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
                'quiz_question_id' => 1,
                'option_text' => 'Lorem ipsum dolor sit amet',
                'is_correct' => 1,
                'display_order' => 1,
                'created' => '2026-12-23 00:59:26',
                'modified' => '2026-12-23 00:59:26',
            ],
        ];
        parent::init();
    }
}
