<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * MailKekka Entity
 *
 * @property int $id
 * @property string|null $haishin_kbn
 * @property int|null $mail_id
 * @property int|null $anzen_id
 * @property int|null $kaiin_id
 * @property string|null $kaiin_no
 * @property string $email
 * @property bool|null $soushin_kekka
 * @property \Cake\I18n\DateTime|null $soushinbi
 *
 * @property \App\Model\Entity\Mail $mail
 * @property \App\Model\Entity\Anzen $anzen
 */
class MailKekka extends Entity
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
        'haishin_kbn' => true,
        'mail_id' => true,
        'anzen_id' => true,
        'kaiin_id' => true,
        'kaiin_no' => true,
        'email' => true,
        'soushin_kekka' => true,
        'soushinbi' => true,
        'mail' => true,
        'anzen' => true,
    ];
}
