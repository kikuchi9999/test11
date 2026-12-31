<?php
declare(strict_types=1);

namespace App\Test\TestCase\Model\Table;

use App\Model\Table\AnzensTable;
use Cake\TestSuite\TestCase;

/**
 * App\Model\Table\AnzensTable Test Case
 */
class AnzensTableTest extends TestCase
{
    /**
     * Test subject
     *
     * @var \App\Model\Table\AnzensTable
     */
    protected $Anzens;

    /**
     * Fixtures
     *
     * @var array<string>
     */
    protected array $fixtures = [
        'app.Anzens',
        'app.Chiikis',
        'app.Countries',
        'app.MailKekkas',
    ];

    /**
     * setUp method
     *
     * @return void
     */
    protected function setUp(): void
    {
        parent::setUp();
        $config = $this->getTableLocator()->exists('Anzens') ? [] : ['className' => AnzensTable::class];
        $this->Anzens = $this->getTableLocator()->get('Anzens', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    protected function tearDown(): void
    {
        unset($this->Anzens);

        parent::tearDown();
    }

    /**
     * Test validationDefault method
     *
     * @return void
     * @link \App\Model\Table\AnzensTable::validationDefault()
     */
    public function testValidationDefault(): void
    {
        $this->markTestIncomplete('Not implemented yet.');
    }

    /**
     * Test buildRules method
     *
     * @return void
     * @link \App\Model\Table\AnzensTable::buildRules()
     */
    public function testBuildRules(): void
    {
        $this->markTestIncomplete('Not implemented yet.');
    }
}
