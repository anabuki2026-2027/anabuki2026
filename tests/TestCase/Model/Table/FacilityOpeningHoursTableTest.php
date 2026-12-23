<?php
declare(strict_types=1);

namespace App\Test\TestCase\Model\Table;

use App\Model\Table\FacilityOpeningHoursTable;
use Cake\TestSuite\TestCase;

/**
 * App\Model\Table\FacilityOpeningHoursTable Test Case
 */
class FacilityOpeningHoursTableTest extends TestCase
{
    /**
     * Test subject
     *
     * @var \App\Model\Table\FacilityOpeningHoursTable
     */
    protected $FacilityOpeningHours;

    /**
     * Fixtures
     *
     * @var array<string>
     */
    protected array $fixtures = [
        'app.FacilityOpeningHours',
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
        $config = $this->getTableLocator()->exists('FacilityOpeningHours') ? [] : ['className' => FacilityOpeningHoursTable::class];
        $this->FacilityOpeningHours = $this->getTableLocator()->get('FacilityOpeningHours', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    protected function tearDown(): void
    {
        unset($this->FacilityOpeningHours);

        parent::tearDown();
    }

    /**
     * Test validationDefault method
     *
     * @return void
     * @link \App\Model\Table\FacilityOpeningHoursTable::validationDefault()
     */
    public function testValidationDefault(): void
    {
        $this->markTestIncomplete('Not implemented yet.');
    }

    /**
     * Test buildRules method
     *
     * @return void
     * @link \App\Model\Table\FacilityOpeningHoursTable::buildRules()
     */
    public function testBuildRules(): void
    {
        $this->markTestIncomplete('Not implemented yet.');
    }
}
