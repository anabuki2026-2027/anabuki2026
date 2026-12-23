<?php
declare(strict_types=1);

namespace App\Test\TestCase\Model\Table;

use App\Model\Table\FacilityConditionTagsTable;
use Cake\TestSuite\TestCase;

/**
 * App\Model\Table\FacilityConditionTagsTable Test Case
 */
class FacilityConditionTagsTableTest extends TestCase
{
    /**
     * Test subject
     *
     * @var \App\Model\Table\FacilityConditionTagsTable
     */
    protected $FacilityConditionTags;

    /**
     * Fixtures
     *
     * @var array<string>
     */
    protected array $fixtures = [
        'app.FacilityConditionTags',
        'app.Facilities',
        'app.ConditionTags',
    ];

    /**
     * setUp method
     *
     * @return void
     */
    protected function setUp(): void
    {
        parent::setUp();
        $config = $this->getTableLocator()->exists('FacilityConditionTags') ? [] : ['className' => FacilityConditionTagsTable::class];
        $this->FacilityConditionTags = $this->getTableLocator()->get('FacilityConditionTags', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    protected function tearDown(): void
    {
        unset($this->FacilityConditionTags);

        parent::tearDown();
    }

    /**
     * Test validationDefault method
     *
     * @return void
     * @link \App\Model\Table\FacilityConditionTagsTable::validationDefault()
     */
    public function testValidationDefault(): void
    {
        $this->markTestIncomplete('Not implemented yet.');
    }

    /**
     * Test buildRules method
     *
     * @return void
     * @link \App\Model\Table\FacilityConditionTagsTable::buildRules()
     */
    public function testBuildRules(): void
    {
        $this->markTestIncomplete('Not implemented yet.');
    }
}
