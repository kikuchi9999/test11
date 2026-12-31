<?php
declare(strict_types=1);

namespace App\Test\TestCase\Model\Table;

use App\Model\Table\ChiikisTable;
use Cake\TestSuite\TestCase;

/**
 * App\Model\Table\ChiikisTable Test Case
 */
class ChiikisTableTest extends TestCase
{
    /**
     * Test subject
     *
     * @var \App\Model\Table\ChiikisTable
     */
    protected $Chiikis;

    /**
     * Fixtures
     *
     * @var array<string>
     */
    protected array $fixtures = [
        'app.Chiikis',
        'app.Countries',
    ];

    /**
     * setUp method
     *
     * @return void
     */
    protected function setUp(): void
    {
        parent::setUp();
        $config = $this->getTableLocator()->exists('Chiikis') ? [] : ['className' => ChiikisTable::class];
        $this->Chiikis = $this->getTableLocator()->get('Chiikis', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    protected function tearDown(): void
    {
        unset($this->Chiikis);

        parent::tearDown();
    }

    /**
     * Test validationDefault method
     *
     * @return void
     * @link \App\Model\Table\ChiikisTable::validationDefault()
     */
    public function testValidationDefault(): void
    {
        $this->markTestIncomplete('Not implemented yet.');
    }
}
