<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * CountriesFixture
 */
class CountriesFixture extends TestFixture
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
                'chiiki_id' => 1.5,
                'country_no' => 1.5,
                'country_name' => 'Lorem ipsum dolor sit amet',
                'id2' => 'Lor',
            ],
        ];
        parent::init();
    }
}
