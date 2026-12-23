<?php
declare(strict_types=1);

namespace App\Test\TestCase\Model\Table;

use App\Model\Table\FacilityAccessibilitiesTable;
use Cake\TestSuite\TestCase;

/**
 * App\Model\Table\FacilityAccessibilitiesTable Test Case
 */
class FacilityAccessibilitiesTableTest extends TestCase
{
    /**
     * Test subject
     *
     * @var \App\Model\Table\FacilityAccessibilitiesTable
     */
    protected $FacilityAccessibilities;

    /**
     * Fixtures
     *
     * @var array<string>
     */
    protected array $fixtures = [
        'app.FacilityAccessibilities',
        'app.Facilities',
        'app.ConfirmedByUsers',
    ];

    /**
     * setUp method
     *
     * @return void
     */
    protected function setUp(): void
    {
        parent::setUp();
        $config = $this->getTableLocator()->exists('FacilityAccessibilities') ? [] : ['className' => FacilityAccessibilitiesTable::class];
        $this->FacilityAccessibilities = $this->getTableLocator()->get('FacilityAccessibilities', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    protected function tearDown(): void
    {
        unset($this->FacilityAccessibilities);

        parent::tearDown();
    }

    /**
     * Test validationDefault method
     *
     * @return void
     * @link \App\Model\Table\FacilityAccessibilitiesTable::validationDefault()
     */
    public function testValidationDefault(): void
    {
        $this->markTestIncomplete('Not implemented yet.');
    }

    /**
     * Test buildRules method
     *
     * @return void
     * @link \App\Model\Table\FacilityAccessibilitiesTable::buildRules()
     */
    public function testBuildRules(): void
    {
        $this->markTestIncomplete('Not implemented yet.');
    }
}
