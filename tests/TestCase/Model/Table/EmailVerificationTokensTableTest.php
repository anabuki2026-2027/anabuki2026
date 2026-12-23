<?php
declare(strict_types=1);

namespace App\Test\TestCase\Model\Table;

use App\Model\Table\EmailVerificationTokensTable;
use Cake\TestSuite\TestCase;

/**
 * App\Model\Table\EmailVerificationTokensTable Test Case
 */
class EmailVerificationTokensTableTest extends TestCase
{
    /**
     * Test subject
     *
     * @var \App\Model\Table\EmailVerificationTokensTable
     */
    protected $EmailVerificationTokens;

    /**
     * Fixtures
     *
     * @var array<string>
     */
    protected array $fixtures = [
        'app.EmailVerificationTokens',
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
        $config = $this->getTableLocator()->exists('EmailVerificationTokens') ? [] : ['className' => EmailVerificationTokensTable::class];
        $this->EmailVerificationTokens = $this->getTableLocator()->get('EmailVerificationTokens', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    protected function tearDown(): void
    {
        unset($this->EmailVerificationTokens);

        parent::tearDown();
    }

    /**
     * Test validationDefault method
     *
     * @return void
     * @link \App\Model\Table\EmailVerificationTokensTable::validationDefault()
     */
    public function testValidationDefault(): void
    {
        $this->markTestIncomplete('Not implemented yet.');
    }

    /**
     * Test buildRules method
     *
     * @return void
     * @link \App\Model\Table\EmailVerificationTokensTable::buildRules()
     */
    public function testBuildRules(): void
    {
        $this->markTestIncomplete('Not implemented yet.');
    }
}
