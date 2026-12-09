<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

class Appointment extends Entity
{
    protected array $_accessible = [
        'client_id' => true,
        'date' => true,
        'procedure' => true,
        'notes' => true,
    ];
}
