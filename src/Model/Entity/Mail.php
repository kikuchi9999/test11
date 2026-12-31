<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

class Mail extends Entity
{
    protected array $_accessible = [
        'caption' => true,
        'message' => true,
        'filename1' => true,
        'filename2' => true,
        'filename3' => true,
        'tsuika_email' => true,
        'delete_flg' => true,
        'to_flg' => true,
        'soushinbi' => true,
        'created' => true,
        'modified' => true,
    ];
}
