<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

class Consent extends Entity
{
    protected array $_accessible = [
        'signer_name' => true,
    ];
}
