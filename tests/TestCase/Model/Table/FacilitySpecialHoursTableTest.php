<?php
declare(strict_types=1);

namespace App\Test\TestCase\Model\Table;

use App\Model\Table\FacilitySpecialHoursTable;
use Cake\TestSuite\TestCase;

/**
 * App\Model\Table\FacilitySpecialHoursTable Test Case
 */
class FacilitySpecialHoursTableTest extends TestCase
{
    /**
     * Test subject
     *
     * @var \App\Model\Table\FacilitySpecialHoursTable
     */
    protected $FacilitySpecialHours;

    /**
     * Fixtures
     *
     * @var array<string>
     */
    protected array $fixtures = [
        'app.FacilitySpecialHours',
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
        $config = $this->getTableLocator()->exists('FacilitySpecialHours') ? [] : ['className' => FacilitySpecialHoursTable::class];
        $this->FacilitySpecialHours = $this->getTableLocator()->get('FacilitySpecialHours', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    protected function tearDown(): void
    {
        unset($this->FacilitySpecialHours);

        parent::tearDown();
    }

    /**
     * Test validationDefault method
     *
     * @return void
     * @link \App\Model\Table\FacilitySpecialHoursTable::validationDefault()
     */
    public function testValidationDefault(): void
    {
        $this->markTestIncomplete('Not implemented yet.');
    }

    /**
     * Test buildRules method
     *
     * @return void
     * @link \App\Model\Table\FacilitySpecialHoursTable::buildRules()
     */
    public function testBuildRules(): void
    {
        $this->markTestIncomplete('Not implemented yet.');
    }
}
