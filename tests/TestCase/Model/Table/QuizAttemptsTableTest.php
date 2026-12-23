<?php
declare(strict_types=1);

namespace App\Test\TestCase\Model\Table;

use App\Model\Table\QuizAttemptsTable;
use Cake\TestSuite\TestCase;

/**
 * App\Model\Table\QuizAttemptsTable Test Case
 */
class QuizAttemptsTableTest extends TestCase
{
    /**
     * Test subject
     *
     * @var \App\Model\Table\QuizAttemptsTable
     */
    protected $QuizAttempts;

    /**
     * Fixtures
     *
     * @var array<string>
     */
    protected array $fixtures = [
        'app.QuizAttempts',
        'app.Users',
        'app.QuizAnswers',
    ];

    /**
     * setUp method
     *
     * @return void
     */
    protected function setUp(): void
    {
        parent::setUp();
        $config = $this->getTableLocator()->exists('QuizAttempts') ? [] : ['className' => QuizAttemptsTable::class];
        $this->QuizAttempts = $this->getTableLocator()->get('QuizAttempts', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    protected function tearDown(): void
    {
        unset($this->QuizAttempts);

        parent::tearDown();
    }

    /**
     * Test validationDefault method
     *
     * @return void
     * @link \App\Model\Table\QuizAttemptsTable::validationDefault()
     */
    public function testValidationDefault(): void
    {
        $this->markTestIncomplete('Not implemented yet.');
    }

    /**
     * Test buildRules method
     *
     * @return void
     * @link \App\Model\Table\QuizAttemptsTable::buildRules()
     */
    public function testBuildRules(): void
    {
        $this->markTestIncomplete('Not implemented yet.');
    }
}
