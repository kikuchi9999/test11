<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * Country Entity
 *
 * @property int $id
 * @property string $chiiki_id
 * @property string $country_no
 * @property string $country_name
 * @property string $id2
 *
 * @property \App\Model\Entity\Chiiki $chiiki
 */
class Country extends Entity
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
        'chiiki_id' => true,
        'country_no' => true,
        'country_name' => true,
        'id2' => true,
        'chiiki' => true,
    ];
}
