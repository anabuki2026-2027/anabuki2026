<?php
declare(strict_types=1);

namespace App\Test\TestCase\Model\Table;

use App\Model\Table\DogBreedsTable;
use Cake\TestSuite\TestCase;

/**
 * App\Model\Table\DogBreedsTable Test Case
 */
class DogBreedsTableTest extends TestCase
{
    /**
     * Test subject
     *
     * @var \App\Model\Table\DogBreedsTable
     */
    protected $DogBreeds;

    /**
     * Fixtures
     *
     * @var array<string>
     */
    protected array $fixtures = [
        'app.DogBreeds',
        'app.DogProfiles',
    ];

    /**
     * setUp method
     *
     * @return void
     */
    protected function setUp(): void
    {
        parent::setUp();
        $config = $this->getTableLocator()->exists('DogBreeds') ? [] : ['className' => DogBreedsTable::class];
        $this->DogBreeds = $this->getTableLocator()->get('DogBreeds', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    protected function tearDown(): void
    {
        unset($this->DogBreeds);

        parent::tearDown();
    }

    /**
     * Test validationDefault method
     *
     * @return void
     * @link \App\Model\Table\DogBreedsTable::validationDefault()
     */
    public function testValidationDefault(): void
    {
        $this->markTestIncomplete('Not implemented yet.');
    }

    /**
     * Test buildRules method
     *
     * @return void
     * @link \App\Model\Table\DogBreedsTable::buildRules()
     */
    public function testBuildRules(): void
    {
        $this->markTestIncomplete('Not implemented yet.');
    }
}
