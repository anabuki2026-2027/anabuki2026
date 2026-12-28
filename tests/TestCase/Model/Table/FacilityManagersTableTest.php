<?php
declare(strict_types=1);

namespace App\Test\TestCase\Model\Table;

use App\Model\Table\FacilityManagersTable;
use Cake\TestSuite\TestCase;

/**
 * App\Model\Table\FacilityManagersTable Test Case
 */
class FacilityManagersTableTest extends TestCase
{
    /**
     * Test subject
     *
     * @var \App\Model\Table\FacilityManagersTable
     */
    protected $FacilityManagers;

    /**
     * Fixtures
     *
     * @var array<string>
     */
    protected array $fixtures = [
        'app.FacilityCategories',
        'app.Users',
        'app.Facilities',
    ];

    /**
     * setUp method
     *
     * @return void
     */
    protected function setUp(): void
    {
        parent::setUp();
        $config = $this->getTableLocator()->exists('FacilityManagers') ? [] : ['className' => FacilityManagersTable::class];
        $this->FacilityManagers = $this->getTableLocator()->get('FacilityManagers', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    protected function tearDown(): void
    {
        unset($this->FacilityManagers);

        parent::tearDown();
    }

    /**
     * Test validationDefault method
     *
     * @return void
     * @link \App\Model\Table\FacilityManagersTable::validationDefault()
     */
    public function testValidationDefault(): void
    {
        $this->markTestIncomplete('Not implemented yet.');
    }

    /**
     * Test buildRules method
     *
     * @return void
     * @link \App\Model\Table\FacilityManagersTable::buildRules()
     */
    public function testBuildRules(): void
    {
        $this->markTestIncomplete('Not implemented yet.');
    }
}
