<?php
declare(strict_types=1);

namespace App\Test\TestCase\Model\Table;

use App\Model\Table\ExpertApplicationsTable;
use Cake\TestSuite\TestCase;

/**
 * App\Model\Table\ExpertApplicationsTable Test Case
 */
class ExpertApplicationsTableTest extends TestCase
{
    /**
     * Test subject
     *
     * @var \App\Model\Table\ExpertApplicationsTable
     */
    protected $ExpertApplications;

    /**
     * Fixtures
     *
     * @var array<string>
     */
    protected array $fixtures = [
        'app.ExpertApplications',
        'app.Users',
        'app.Qualifications',
        'app.ReviewerUsers',
        'app.ExpertApplicationDocuments',
    ];

    /**
     * setUp method
     *
     * @return void
     */
    protected function setUp(): void
    {
        parent::setUp();
        $config = $this->getTableLocator()->exists('ExpertApplications') ? [] : ['className' => ExpertApplicationsTable::class];
        $this->ExpertApplications = $this->getTableLocator()->get('ExpertApplications', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    protected function tearDown(): void
    {
        unset($this->ExpertApplications);

        parent::tearDown();
    }

    /**
     * Test validationDefault method
     *
     * @return void
     * @link \App\Model\Table\ExpertApplicationsTable::validationDefault()
     */
    public function testValidationDefault(): void
    {
        $this->markTestIncomplete('Not implemented yet.');
    }

    /**
     * Test buildRules method
     *
     * @return void
     * @link \App\Model\Table\ExpertApplicationsTable::buildRules()
     */
    public function testBuildRules(): void
    {
        $this->markTestIncomplete('Not implemented yet.');
    }
}
