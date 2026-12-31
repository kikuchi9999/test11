<?php
declare(strict_types=1);

namespace App\Test\TestCase\Model\Table;

use App\Model\Table\ChiikiTable;
use Cake\TestSuite\TestCase;

/**
 * App\Model\Table\ChiikiTable Test Case
 */
class ChiikiTableTest extends TestCase
{
    /**
     * Test subject
     *
     * @var \App\Model\Table\ChiikiTable
     */
    protected $Chiiki;

    /**
     * Fixtures
     *
     * @var array<string>
     */
    protected array $fixtures = [
        'app.Chiiki',
        'app.Anzens',
        'app.Country',
    ];

    /**
     * setUp method
     *
     * @return void
     */
    protected function setUp(): void
    {
        parent::setUp();
        $config = $this->getTableLocator()->exists('Chiiki') ? [] : ['className' => ChiikiTable::class];
        $this->Chiiki = $this->getTableLocator()->get('Chiiki', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    protected function tearDown(): void
    {
        unset($this->Chiiki);

        parent::tearDown();
    }

    /**
     * Test validationDefault method
     *
     * @return void
     * @link \App\Model\Table\ChiikiTable::validationDefault()
     */
    public function testValidationDefault(): void
    {
        $this->markTestIncomplete('Not implemented yet.');
    }
}
