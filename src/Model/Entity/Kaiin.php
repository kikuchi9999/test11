<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * Kaiin Entity
 *
 * @property int $id
 * @property string|null $kaiin_no
 * @property string|null $password
 * @property bool|null $duplicate
 * @property string|null $company
 * @property string|null $company_kana
 * @property string|null $yakuin_yakusyoku
 * @property string|null $yakuin_miyoji
 * @property string|null $yakuin_namae
 * @property string|null $yakuin_miyoji_kana
 * @property string|null $yakuin_namae_kana
 * @property string|null $tantou_busyo
 * @property string|null $tantou_busyo_kana
 * @property string|null $tantou_yakusyoku
 * @property string|null $tantou_miyoji
 * @property string|null $tantou_namae
 * @property string|null $tantou_miyoji_kana
 * @property string|null $tantou_namae_kana
 * @property string|null $tantou_yuubinno1
 * @property string|null $tantou_yuubinno2
 * @property int|null $tantou_ken_cd
 * @property int|null $tantou_ken
 * @property string|null $tantou_shi
 * @property string|null $tantou_banchi
 * @property string|null $tantou_tel
 * @property string|null $tantou_tel1
 * @property string|null $tantou_tel2
 * @property string|null $tantou_tel3
 * @property string|null $tantou_fax
 * @property string|null $tantou_fax1
 * @property string|null $tantou_fax2
 * @property string|null $tantou_fax3
 * @property string|null $tantou_email
 * @property int|null $gyousyu
 * @property int|null $hakensyasuu
 * @property string|null $hakenchiiki
 * @property int|null $hakenchiiki_id
 * @property string|null $hakenkokumei
 * @property string|null $bikou
 * @property string|null $keiri_company
 * @property string|null $keiri_company_kana
 * @property string|null $keiri_busyo
 * @property string|null $keiri_busyo_kana
 * @property string|null $keiri_yakusyoku
 * @property string|null $keiri_miyoji
 * @property string|null $keiri_namae
 * @property string|null $keiri_miyoji_kana
 * @property string|null $keiri_namae_kana
 * @property string|null $keiri_yuubinno1
 * @property string|null $keiri_yuubinno2
 * @property string|null $keiri_ken
 * @property string|null $keiri_shi
 * @property string|null $keiri_banchi
 * @property string|null $keiri_tel
 * @property string|null $keiri_tel1
 * @property string|null $keiri_tel2
 * @property string|null $keiri_tel3
 * @property string|null $keiri_fax
 * @property string|null $keiri_fax1
 * @property string|null $keiri_fax2
 * @property string|null $keiri_fax3
 * @property string|null $keiri_email
 * @property \Cake\I18n\Date|null $nyuukaibi
 * @property \Cake\I18n\Date|null $nyuukaikin
 * @property string|null $nennkaihi
 * @property bool|null $taikai_flg
 * @property \Cake\I18n\Date|null $taikaibi
 * @property \Cake\I18n\DateTime|null $taikai_syoribi
 * @property int|null $old_no
 * @property \Cake\I18n\DateTime|null $tourokubi
 * @property \Cake\I18n\DateTime|null $koushinbi
 *
 * @property \App\Model\Entity\MailKekka[] $mail_kekkas
 * @property \App\Model\Entity\Nyuukin[] $nyuukins
 */
class Kaiin extends Entity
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
        'kaiin_no' => true,
        'password' => true,
        'duplicate' => true,
        'company' => true,
        'company_kana' => true,
        'yakuin_yakusyoku' => true,
        'yakuin_miyoji' => true,
        'yakuin_namae' => true,
        'yakuin_miyoji_kana' => true,
        'yakuin_namae_kana' => true,
        'tantou_busyo' => true,
        'tantou_busyo_kana' => true,
        'tantou_yakusyoku' => true,
        'tantou_miyoji' => true,
        'tantou_namae' => true,
        'tantou_miyoji_kana' => true,
        'tantou_namae_kana' => true,
        'tantou_yuubinno1' => true,
        'tantou_yuubinno2' => true,
        'tantou_ken_cd' => true,
        'tantou_ken' => true,
        'tantou_shi' => true,
        'tantou_banchi' => true,
        'tantou_tel' => true,
        'tantou_tel1' => true,
        'tantou_tel2' => true,
        'tantou_tel3' => true,
        'tantou_fax' => true,
        'tantou_fax1' => true,
        'tantou_fax2' => true,
        'tantou_fax3' => true,
        'tantou_email' => true,
        'gyousyu' => true,
        'hakensyasuu' => true,
        'hakenchiiki' => true,
        'hakenchiiki_id' => true,
        'hakenkokumei' => true,
        'bikou' => true,
        'keiri_company' => true,
        'keiri_company_kana' => true,
        'keiri_busyo' => true,
        'keiri_busyo_kana' => true,
        'keiri_yakusyoku' => true,
        'keiri_miyoji' => true,
        'keiri_namae' => true,
        'keiri_miyoji_kana' => true,
        'keiri_namae_kana' => true,
        'keiri_yuubinno1' => true,
        'keiri_yuubinno2' => true,
        'keiri_ken' => true,
        'keiri_shi' => true,
        'keiri_banchi' => true,
        'keiri_tel' => true,
        'keiri_tel1' => true,
        'keiri_tel2' => true,
        'keiri_tel3' => true,
        'keiri_fax' => true,
        'keiri_fax1' => true,
        'keiri_fax2' => true,
        'keiri_fax3' => true,
        'keiri_email' => true,
        'nyuukaibi' => true,
        'nyuukaikin' => true,
        'nennkaihi' => true,
        'taikai_flg' => true,
        'taikaibi' => true,
        'taikai_syoribi' => true,
        'old_no' => true,
        'tourokubi' => true,
        'koushinbi' => true,
        'mail_kekkas' => true,
        'nyuukins' => true,
    ];

    protected function _getTantouShimei()
    {
        return $this->tantou_miyoji . '  ' . $this->tantou_namae;
    }
    protected function _getTantouShimeikana()
    {
        return $this->tantou_miyoji_kana . '  ' . $this->tantou_namae_kana;
    }
    protected function _getTel()
    {
        return $this->tantou_tel1 . '  ' . $this->tantou_tel2 . '  ' . $this->tantou_tel3;
    }
    /**
     * Fields that are excluded from JSON versions of the entity.
     *
     * @var list<string>
     */
    protected array $_hidden = [
        'password',
    ];
}
