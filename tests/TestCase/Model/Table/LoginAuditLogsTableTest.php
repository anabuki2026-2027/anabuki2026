<?php
declare(strict_types=1);

namespace App\Test\TestCase\Model\Table;

use App\Model\Table\LoginAuditLogsTable;
use Cake\TestSuite\TestCase;

/**
 * App\Model\Table\LoginAuditLogsTable Test Case
 */
class LoginAuditLogsTableTest extends TestCase
{
    /**
     * Test subject
     *
     * @var \App\Model\Table\LoginAuditLogsTable
     */
    protected $LoginAuditLogs;

    /**
     * Fixtures
     *
     * @var array<string>
     */
    protected array $fixtures = [
        'app.LoginAuditLogs',
        'app.Users',
    ];

    /**
     * setUp method
     *
     * @return void
     */
    protected function setUp(): void
    {
        parent::setUp();
        $config = $this->getTableLocator()->exists('LoginAuditLogs') ? [] : ['className' => LoginAuditLogsTable::class];
        $this->LoginAuditLogs = $this->getTableLocator()->get('LoginAuditLogs', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    protected function tearDown(): void
    {
        unset($this->LoginAuditLogs);

        parent::tearDown();
    }

    /**
     * Test validationDefault method
     *
     * @return void
     * @link \App\Model\Table\LoginAuditLogsTable::validationDefault()
     */
    public function testValidationDefault(): void
    {
        $this->markTestIncomplete('Not implemented yet.');
    }

    /**
     * Test buildRules method
     *
     * @return void
     * @link \App\Model\Table\LoginAuditLogsTable::buildRules()
     */
    public function testBuildRules(): void
    {
        $this->markTestIncomplete('Not implemented yet.');
    }
}
