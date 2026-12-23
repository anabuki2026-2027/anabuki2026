<?php
declare(strict_types=1);

namespace App\Test\TestCase\Model\Table;

use App\Model\Table\QuizAnswersTable;
use Cake\TestSuite\TestCase;

/**
 * App\Model\Table\QuizAnswersTable Test Case
 */
class QuizAnswersTableTest extends TestCase
{
    /**
     * Test subject
     *
     * @var \App\Model\Table\QuizAnswersTable
     */
    protected $QuizAnswers;

    /**
     * Fixtures
     *
     * @var array<string>
     */
    protected array $fixtures = [
        'app.QuizAnswers',
        'app.QuizAttempts',
        'app.QuizQuestions',
        'app.SelectedOptions',
    ];

    /**
     * setUp method
     *
     * @return void
     */
    protected function setUp(): void
    {
        parent::setUp();
        $config = $this->getTableLocator()->exists('QuizAnswers') ? [] : ['className' => QuizAnswersTable::class];
        $this->QuizAnswers = $this->getTableLocator()->get('QuizAnswers', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    protected function tearDown(): void
    {
        unset($this->QuizAnswers);

        parent::tearDown();
    }

    /**
     * Test validationDefault method
     *
     * @return void
     * @link \App\Model\Table\QuizAnswersTable::validationDefault()
     */
    public function testValidationDefault(): void
    {
        $this->markTestIncomplete('Not implemented yet.');
    }

    /**
     * Test buildRules method
     *
     * @return void
     * @link \App\Model\Table\QuizAnswersTable::buildRules()
     */
    public function testBuildRules(): void
    {
        $this->markTestIncomplete('Not implemented yet.');
    }
}
