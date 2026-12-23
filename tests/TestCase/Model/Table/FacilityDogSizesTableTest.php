<?php
declare(strict_types=1);

namespace App\Test\TestCase\Model\Table;

use App\Model\Table\FacilityDogSizesTable;
use Cake\TestSuite\TestCase;

/**
 * App\Model\Table\FacilityDogSizesTable Test Case
 */
class FacilityDogSizesTableTest extends TestCase
{
    /**
     * Test subject
     *
     * @var \App\Model\Table\FacilityDogSizesTable
     */
    protected $FacilityDogSizes;

    /**
     * Fixtures
     *
     * @var array<string>
     */
    protected array $fixtures = [
        'app.FacilityDogSizes',
        'app.Facilities',
        'app.DogSizes',
    ];

    /**
     * setUp method
     *
     * @return void
     */
    protected function setUp(): void
    {
        parent::setUp();
        $config = $this->getTableLocator()->exists('FacilityDogSizes') ? [] : ['className' => FacilityDogSizesTable::class];
        $this->FacilityDogSizes = $this->getTableLocator()->get('FacilityDogSizes', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    protected function tearDown(): void
    {
        unset($this->FacilityDogSizes);

        parent::tearDown();
    }

    /**
     * Test validationDefault method
     *
     * @return void
     * @link \App\Model\Table\FacilityDogSizesTable::validationDefault()
     */
    public function testValidationDefault(): void
    {
        $this->markTestIncomplete('Not implemented yet.');
    }

    /**
     * Test buildRules method
     *
     * @return void
     * @link \App\Model\Table\FacilityDogSizesTable::buildRules()
     */
    public function testBuildRules(): void
    {
        $this->markTestIncomplete('Not implemented yet.');
    }
}
