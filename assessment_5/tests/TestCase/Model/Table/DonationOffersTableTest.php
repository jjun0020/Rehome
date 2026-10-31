<?php
declare(strict_types=1);

namespace App\Test\TestCase\Model\Table;

use App\Model\Table\DonationOffersTable;
use Cake\TestSuite\TestCase;

/**
 * App\Model\Table\DonationOffersTable Test Case
 */
class DonationOffersTableTest extends TestCase
{
    /**
     * Test subject
     *
     * @var \App\Model\Table\DonationOffersTable
     */
    protected $DonationOffers;

    /**
     * Fixtures
     *
     * @var array<string>
     */
    protected array $fixtures = [
        'app.DonationOffers',
    ];

    /**
     * setUp method
     *
     * @return void
     */
    protected function setUp(): void
    {
        parent::setUp();
        $config = $this->getTableLocator()->exists('DonationOffers') ? [] : ['className' => DonationOffersTable::class];
        $this->DonationOffers = $this->getTableLocator()->get('DonationOffers', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    protected function tearDown(): void
    {
        unset($this->DonationOffers);

        parent::tearDown();
    }

    /**
     * Test validationDefault method
     *
     * @return void
     * @link \App\Model\Table\DonationOffersTable::validationDefault()
     */
    public function testValidationDefault(): void
    {
        $this->markTestIncomplete('Not implemented yet.');
    }
}
