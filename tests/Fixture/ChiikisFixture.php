<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * ChiikisFixture
 */
class ChiikisFixture extends TestFixture
{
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
                'chiiki_name' => 'Lorem ipsum dolor sit ',
                'old__id' => 1.5,
            ],
        ];
        parent::init();
    }
}
