<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * ChiikiFixture
 */
class ChiikiFixture extends TestFixture
{
    /**
     * Table name
     *
     * @var string
     */
    public string $table = 'chiiki';
    /**
     * Init method
     *
     * @return void
     */
    public function init(): void
    {
        $this->records = [
            [
                'id' => 1,
                'chiiki_name' => 1,
            ],
        ];
        parent::init();
    }
}
