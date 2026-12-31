<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * Anzen Entity
 *
 * @property int $id
 * @property string|null $caption
 * @property string|null $message
 * @property bool|null $open_flg
 * @property string $chiikis_id
 * @property string $countries_id
 * @property string $country2
 * @property string $chiiki1
 * @property string $chiiki2
 * @property string $chiiki3
 * @property string $chiiki4
 * @property string $chiiki5
 * @property string $chiiki6
 * @property string $chiiki7
 * @property string|null $tsuika_email
 * @property string $to_flg
 * @property bool $soushin_flg
 * @property int $soushin_suu
 * @property \Cake\I18n\DateTime $soushinbi
 * @property \Cake\I18n\DateTime|null $tourokubi
 * @property \Cake\I18n\DateTime|null $koushinbi
 *
 * @property \App\Model\Entity\Chiiki $chiiki
 * @property \App\Model\Entity\Country $country
 * @property \App\Model\Entity\MailKekka[] $mail_kekkas
 */
class Anzen extends Entity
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
        'caption' => true,
        'message' => true,
        'open_flg' => true,
        'chiikis_id' => true,
        'countries_id' => true,
        'country2' => true,
        'chiiki1' => true,
        'chiiki2' => true,
        'chiiki3' => true,
        'chiiki4' => true,
        'chiiki5' => true,
        'chiiki6' => true,
        'chiiki7' => true,
        'tsuika_email' => true,
        'to_flg' => true,
        'soushin_flg' => true,
        'soushin_suu' => true,
        'soushinbi' => true,
        'tourokubi' => true,
        'koushinbi' => true,
        'chiiki' => true,
        'country' => true,
        'mail_kekkas' => true,
    ];
}
