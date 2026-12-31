<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * Chiiki Entity
 *
 * @property int $id
 * @property string $chiiki_name
 * @property string $old__id
 *
 * @property \App\Model\Entity\Country[] $countries
 */
class Chiiki extends Entity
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
        'chiiki_name' => true,
        'old__id' => true,
        'countries' => true,
    ];
}
