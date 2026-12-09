<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

class Photo extends Entity
{
    protected array $_accessible = [
        'client_id' => true,
        'anamnesis_id' => true,
        'appointment_id' => true,
        'foot' => true,
        'caption' => true,
    ];
}
