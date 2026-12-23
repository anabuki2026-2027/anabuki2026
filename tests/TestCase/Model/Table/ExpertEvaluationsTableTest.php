<?php
declare(strict_types=1);

namespace App\Test\TestCase\Model\Table;

use App\Model\Table\ExpertEvaluationsTable;
use Cake\TestSuite\TestCase;

/**
 * App\Model\Table\ExpertEvaluationsTable Test Case
 */
class ExpertEvaluationsTableTest extends TestCase
{
    /**
     * Test subject
     *
     * @var \App\Model\Table\ExpertEvaluationsTable
     */
    protected $ExpertEvaluations;

    /**
     * Fixtures
     *
     * @var array<string>
     */
    protected array $fixtures = [
        'app.ExpertEvaluations',
        'app.Facilities',
        'app.Users',
        'app.ReviewReports',
    ];

    /**
     * setUp method
     *
     * @return void
     */
    protected function setUp(): void
    {
        parent::setUp();
        $config = $this->getTableLocator()->exists('ExpertEvaluations') ? [] : ['className' => ExpertEvaluationsTable::class];
        $this->ExpertEvaluations = $this->getTableLocator()->get('ExpertEvaluations', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    protected function tearDown(): void
    {
        unset($this->ExpertEvaluations);

        parent::tearDown();
    }

    /**
     * Test validationDefault method
     *
     * @return void
     * @link \App\Model\Table\ExpertEvaluationsTable::validationDefault()
     */
    public function testValidationDefault(): void
    {
        $this->markTestIncomplete('Not implemented yet.');
    }

    /**
     * Test buildRules method
     *
     * @return void
     * @link \App\Model\Table\ExpertEvaluationsTable::buildRules()
     */
    public function testBuildRules(): void
    {
        $this->markTestIncomplete('Not implemented yet.');
    }
}
