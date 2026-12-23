<?php
declare(strict_types=1);

namespace App\Test\TestCase\Model\Table;

use App\Model\Table\DogProfilesTable;
use Cake\TestSuite\TestCase;

/**
 * App\Model\Table\DogProfilesTable Test Case
 */
class DogProfilesTableTest extends TestCase
{
    /**
     * Test subject
     *
     * @var \App\Model\Table\DogProfilesTable
     */
    protected $DogProfiles;

    /**
     * Fixtures
     *
     * @var array<string>
     */
    protected array $fixtures = [
        'app.DogProfiles',
        'app.Users',
        'app.DogBreeds',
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
        $config = $this->getTableLocator()->exists('DogProfiles') ? [] : ['className' => DogProfilesTable::class];
        $this->DogProfiles = $this->getTableLocator()->get('DogProfiles', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    protected function tearDown(): void
    {
        unset($this->DogProfiles);

        parent::tearDown();
    }

    /**
     * Test validationDefault method
     *
     * @return void
     * @link \App\Model\Table\DogProfilesTable::validationDefault()
     */
    public function testValidationDefault(): void
    {
        $this->markTestIncomplete('Not implemented yet.');
    }

    /**
     * Test buildRules method
     *
     * @return void
     * @link \App\Model\Table\DogProfilesTable::buildRules()
     */
    public function testBuildRules(): void
    {
        $this->markTestIncomplete('Not implemented yet.');
    }
}
