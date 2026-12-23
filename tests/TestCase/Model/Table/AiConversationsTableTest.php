<?php
declare(strict_types=1);

namespace App\Test\TestCase\Model\Table;

use App\Model\Table\AiConversationsTable;
use Cake\TestSuite\TestCase;

/**
 * App\Model\Table\AiConversationsTable Test Case
 */
class AiConversationsTableTest extends TestCase
{
    /**
     * Test subject
     *
     * @var \App\Model\Table\AiConversationsTable
     */
    protected $AiConversations;

    /**
     * Fixtures
     *
     * @var array<string>
     */
    protected array $fixtures = [
        'app.AiConversations',
        'app.Users',
        'app.AiMessages',
        'app.AiUsageLogs',
    ];

    /**
     * setUp method
     *
     * @return void
     */
    protected function setUp(): void
    {
        parent::setUp();
        $config = $this->getTableLocator()->exists('AiConversations') ? [] : ['className' => AiConversationsTable::class];
        $this->AiConversations = $this->getTableLocator()->get('AiConversations', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    protected function tearDown(): void
    {
        unset($this->AiConversations);

        parent::tearDown();
    }

    /**
     * Test validationDefault method
     *
     * @return void
     * @link \App\Model\Table\AiConversationsTable::validationDefault()
     */
    public function testValidationDefault(): void
    {
        $this->markTestIncomplete('Not implemented yet.');
    }

    /**
     * Test buildRules method
     *
     * @return void
     * @link \App\Model\Table\AiConversationsTable::buildRules()
     */
    public function testBuildRules(): void
    {
        $this->markTestIncomplete('Not implemented yet.');
    }
}
