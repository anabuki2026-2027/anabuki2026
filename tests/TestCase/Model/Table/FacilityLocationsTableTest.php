<?php
declare(strict_types=1);

namespace App\Test\TestCase\Model\Table;

use App\Model\Table\FacilityLocationsTable;
use Cake\TestSuite\TestCase;

/**
 * App\Model\Table\FacilityLocationsTable Test Case
 */
class FacilityLocationsTableTest extends TestCase
{
    /**
     * Test subject
     *
     * @var \App\Model\Table\FacilityLocationsTable
     */
    protected $FacilityLocations;

    /**
     * Fixtures
     *
     * @var array<string>
     */
    protected array $fixtures = [
        'app.FacilityCategories',
        'app.Regions',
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
        $config = $this->getTableLocator()->exists('FacilityLocations') ? [] : ['className' => FacilityLocationsTable::class];
        $this->FacilityLocations = $this->getTableLocator()->get('FacilityLocations', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    protected function tearDown(): void
    {
        unset($this->FacilityLocations);

        parent::tearDown();
    }

    /**
     * Test validationDefault method
     *
     * @return void
     * @link \App\Model\Table\FacilityLocationsTable::validationDefault()
     */
    public function testValidationDefault(): void
    {
        $this->markTestIncomplete('Not implemented yet.');
    }

    /**
     * Test buildRules method
     *
     * @return void
     * @link \App\Model\Table\FacilityLocationsTable::buildRules()
     */
    public function testBuildRules(): void
    {
        $this->markTestIncomplete('Not implemented yet.');
    }
}
