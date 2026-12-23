<?php
declare(strict_types=1);

namespace App\Test\TestCase\Model\Table;

use App\Model\Table\DogSizesTable;
use Cake\TestSuite\TestCase;

/**
 * App\Model\Table\DogSizesTable Test Case
 */
class DogSizesTableTest extends TestCase
{
    /**
     * Test subject
     *
     * @var \App\Model\Table\DogSizesTable
     */
    protected $DogSizes;

    /**
     * Fixtures
     *
     * @var array<string>
     */
    protected array $fixtures = [
        'app.DogSizes',
        'app.DogProfiles',
        'app.FacilityDogSizes',
    ];

    /**
     * setUp method
     *
     * @return void
     */
    protected function setUp(): void
    {
        parent::setUp();
        $config = $this->getTableLocator()->exists('DogSizes') ? [] : ['className' => DogSizesTable::class];
        $this->DogSizes = $this->getTableLocator()->get('DogSizes', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    protected function tearDown(): void
    {
        unset($this->DogSizes);

        parent::tearDown();
    }

    /**
     * Test validationDefault method
     *
     * @return void
     * @link \App\Model\Table\DogSizesTable::validationDefault()
     */
    public function testValidationDefault(): void
    {
        $this->markTestIncomplete('Not implemented yet.');
    }

    /**
     * Test buildRules method
     *
     * @return void
     * @link \App\Model\Table\DogSizesTable::buildRules()
     */
    public function testBuildRules(): void
    {
        $this->markTestIncomplete('Not implemented yet.');
    }
}
