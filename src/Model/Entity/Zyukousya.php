<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

class Zyukousya extends Entity
{
    /**
     * Allow generic maintenance screens to patch table columns without
     * hand-updating this entity every time the schema changes.
     *
     * @var array<string, bool>
     */
    protected array $_accessible = [
        '*' => true,
        'id' => false,
    ];
}
