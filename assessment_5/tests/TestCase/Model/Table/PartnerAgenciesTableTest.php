<?php
declare(strict_types=1);

namespace App\Test\TestCase\Model\Table;

use App\Model\Table\PartnerAgenciesTable;
use Cake\TestSuite\TestCase;

/**
 * App\Model\Table\PartnerAgenciesTable Test Case
 */
class PartnerAgenciesTableTest extends TestCase
{
    /**
     * Test subject
     *
     * @var \App\Model\Table\PartnerAgenciesTable
     */
    protected $PartnerAgencies;

    /**
     * Fixtures
     *
     * @var array<string>
     */
    protected array $fixtures = [
        'app.PartnerAgencies',
    ];

    /**
     * setUp method
     *
     * @return void
     */
    protected function setUp(): void
    {
        parent::setUp();
        $config = $this->getTableLocator()->exists('PartnerAgencies') ? [] : ['className' => PartnerAgenciesTable::class];
        $this->PartnerAgencies = $this->getTableLocator()->get('PartnerAgencies', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    protected function tearDown(): void
    {
        unset($this->PartnerAgencies);

        parent::tearDown();
    }

    /**
     * Test validationDefault method
     *
     * @return void
     * @link \App\Model\Table\PartnerAgenciesTable::validationDefault()
     */
    public function testValidationDefault(): void
    {
        $this->markTestIncomplete('Not implemented yet.');
    }
}
