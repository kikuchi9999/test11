<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * CountryFixture
 */
class CountryFixture extends TestFixture
{
    /**
     * Table name
     *
     * @var string
     */
    public string $table = 'country';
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
                'chiiki_id' => 'Lo',
                'country_name' => 'Lorem ipsum dolor sit amet',
                'id2' => 'Lor',
            ],
        ];
        parent::init();
    }
}
