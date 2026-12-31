<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * Seminar Entity
 *
 * @property int $id
 * @property int|null $seminar_no
 * @property int $bosyuu_kbn
 * @property string|null $title
 * @property string|null $endai
 * @property string|null $koushi
 * @property string|null $gaiyou
 * @property string|null $syousai
 * @property \Cake\I18n\Date|null $kaisaibi
 * @property string|null $kaisaibi_txt
 * @property string|null $kaisaijikan
 * @property string|null $hiyou
 * @property string|null $teiin
 * @property string|null $kaizyou_name
 * @property string|null $kaizyou_address
 * @property string|null $kaizyou_renrakusaki
 * @property string|null $kaizyou_url
 * @property string|null $kaizyou_koutsuu
 * @property string|null $kaizyou_syousai
 * @property int|null $uketsuke_suu
 * @property int|null $uketsuke_teiin
 * @property \Cake\I18n\Date|null $uketsuke_kaishibi
 * @property \Cake\I18n\Date|null $uketsuke_shimekiribi
 * @property string|null $kaiin_title
 * @property string|null $kaiin_endai
 * @property string|null $kaiin_koushi
 * @property string|null $kaiin_gaiyou
 * @property string|null $kaiin_syousai
 * @property \Cake\I18n\Date|null $kaiin_kaisaibi
 * @property string|null $kaiin_kaisaibi_txt
 * @property string|null $kaiin_kaisaijikan
 * @property string|null $kaiin_hiyou
 * @property string|null $kaiin_teiin
 * @property string|null $kaiin_kaizyou_name
 * @property string|null $kaiin_kaizyou_address
 * @property string|null $kaiin_kaizyou_renrakusaki
 * @property string|null $kaiin_kaizyou_url
 * @property string|null $kaiin_kaizyou_koutsuu
 * @property int|null $kaiin_uketsuke_suu
 * @property int|null $kaiin_uketsuke_teiin
 * @property \Cake\I18n\Date|null $kaiin_uketsuke_kaishibi
 * @property \Cake\I18n\Date|null $kaiin_uketsuke_shimekiribi
 * @property bool $open_flg
 * @property bool $bosyuu_flg
 * @property bool $del_flg
 * @property \Cake\I18n\DateTime|null $tourokubi
 * @property \Cake\I18n\DateTime $koushinbi
 */
class Seminar extends Entity
{
    /**
     * Fields that can be mass assigned using newEntity() or patchEntity().
     *
     * Note that when '*' is set to true, this allows all unspecified fields to
     * be mass assigned. For security purposes, it is advised to set '*' to false
     * (or remove it), and explicitly make individual fields accessible as needed.
     *
     * @var array<string, bool>
     */
    protected array $_accessible = [
        'seminar_no' => true,
        'bosyuu_kbn' => true,
        'title' => true,
        'endai' => true,
        'koushi' => true,
        'gaiyou' => true,
        'syousai' => true,
        'kaisaibi' => true,
        'kaisaibi_txt' => true,
        'kaisaijikan' => true,
        'hiyou' => true,
        'teiin' => true,
        'kaizyou_name' => true,
        'kaizyou_address' => true,
        'kaizyou_renrakusaki' => true,
        'kaizyou_url' => true,
        'kaizyou_koutsuu' => true,
        'kaizyou_syousai' => true,
        'uketsuke_suu' => true,
        'uketsuke_teiin' => true,
        'uketsuke_kaishibi' => true,
        'uketsuke_shimekiribi' => true,
        'kaiin_title' => true,
        'kaiin_endai' => true,
        'kaiin_koushi' => true,
        'kaiin_gaiyou' => true,
        'kaiin_syousai' => true,
        'kaiin_kaisaibi' => true,
        'kaiin_kaisaibi_txt' => true,
        'kaiin_kaisaijikan' => true,
        'kaiin_hiyou' => true,
        'kaiin_teiin' => true,
        'kaiin_kaizyou_name' => true,
        'kaiin_kaizyou_address' => true,
        'kaiin_kaizyou_renrakusaki' => true,
        'kaiin_kaizyou_url' => true,
        'kaiin_kaizyou_koutsuu' => true,
        'kaiin_uketsuke_suu' => true,
        'kaiin_uketsuke_teiin' => true,
        'kaiin_uketsuke_kaishibi' => true,
        'kaiin_uketsuke_shimekiribi' => true,
        'open_flg' => true,
        'bosyuu_flg' => true,
        'del_flg' => true,
        'tourokubi' => true,
        'koushinbi' => true,
    ];
}
