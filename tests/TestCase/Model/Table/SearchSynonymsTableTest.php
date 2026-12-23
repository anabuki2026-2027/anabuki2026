<?php
declare(strict_types=1);

namespace App\Test\TestCase\Model\Table;

use App\Model\Table\SearchSynonymsTable;
use Cake\TestSuite\TestCase;

/**
 * App\Model\Table\SearchSynonymsTable Test Case
 */
class SearchSynonymsTableTest extends TestCase
{
    /**
     * Test subject
     *
     * @var \App\Model\Table\SearchSynonymsTable
     */
    protected $SearchSynonyms;

    /**
     * Fixtures
     *
     * @var array<string>
     */
    protected array $fixtures = [
        'app.SearchSynonyms',
    ];

    /**
     * setUp method
     *
     * @return void
     */
    protected function setUp(): void
    {
        parent::setUp();
        $config = $this->getTableLocator()->exists('SearchSynonyms') ? [] : ['className' => SearchSynonymsTable::class];
        $this->SearchSynonyms = $this->getTableLocator()->get('SearchSynonyms', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    protected function tearDown(): void
    {
        unset($this->SearchSynonyms);

        parent::tearDown();
    }

    /**
     * Test validationDefault method
     *
     * @return void
     * @link \App\Model\Table\SearchSynonymsTable::validationDefault()
     */
    public function testValidationDefault(): void
    {
        $this->markTestIncomplete('Not implemented yet.');
    }

    /**
     * Test buildRules method
     *
     * @return void
     * @link \App\Model\Table\SearchSynonymsTable::buildRules()
     */
    public function testBuildRules(): void
    {
        $this->markTestIncomplete('Not implemented yet.');
    }
}
