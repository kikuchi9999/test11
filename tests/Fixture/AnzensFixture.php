<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * AnzensFixture
 */
class AnzensFixture extends TestFixture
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
                'caption' => 'Lorem ipsum dolor sit amet',
                'message' => 'Lorem ipsum dolor sit amet, aliquet feugiat. Convallis morbi fringilla gravida, phasellus feugiat dapibus velit nunc, pulvinar eget sollicitudin venenatis cum nullam, vivamus ut a sed, mollitia lectus. Nulla vestibulum massa neque ut et, id hendrerit sit, feugiat in taciti enim proin nibh, tempor dignissim, rhoncus duis vestibulum nunc mattis convallis.',
                'open_flg' => 1,
                'chiikis_id' => 1.5,
                'countries_id' => 1.5,
                'country2' => 'Lor',
                'chiiki1' => 'Lorem ipsum dolor sit amet',
                'chiiki2' => 'Lorem ipsum dolor sit amet',
                'chiiki3' => 'Lorem ipsum dolor sit amet',
                'chiiki4' => 'Lorem ipsum dolor sit amet',
                'chiiki5' => 'Lorem ipsum dolor sit amet',
                'chiiki6' => 'Lorem ipsum dolor sit amet',
                'chiiki7' => 'Lorem ipsum dolor sit amet',
                'tsuika_email' => 'Lorem ipsum dolor sit amet, aliquet feugiat. Convallis morbi fringilla gravida, phasellus feugiat dapibus velit nunc, pulvinar eget sollicitudin venenatis cum nullam, vivamus ut a sed, mollitia lectus. Nulla vestibulum massa neque ut et, id hendrerit sit, feugiat in taciti enim proin nibh, tempor dignissim, rhoncus duis vestibulum nunc mattis convallis.',
                'to_flg' => '',
                'soushin_flg' => 1,
                'soushin_suu' => 1,
                'soushinbi' => '2026-01-21 07:52:34',
                'tourokubi' => '2026-01-21 07:52:34',
                'koushinbi' => '2026-01-21 07:52:34',
            ],
        ];
        parent::init();
    }
}
