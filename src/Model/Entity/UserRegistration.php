<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

class UserRegistration extends Entity
{
    protected array $_accessible = [
        'kaisyamei' => true,
        'syozoku' => true,
        'miyoji' => true,
        'namae' => true,
        'email' => true,
        'created' => true,
        'modified' => true,
    ];
}
