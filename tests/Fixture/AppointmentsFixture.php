<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

class AppointmentsFixture extends TestFixture
{
    public function init(): void
    {
        $this->records = [
            ['id' => 1, 'tenant_id' => 1, 'client_id' => 1, 'user_id' => 2, 'date' => '2026-01-03', 'procedure_name' => 'Curativo', 'notes' => null, 'created' => '2026-01-03 10:00:00', 'modified' => '2026-01-03 10:00:00'],
            ['id' => 2, 'tenant_id' => 2, 'client_id' => 3, 'user_id' => 3, 'date' => '2026-01-03', 'procedure_name' => 'Procedimento do B', 'notes' => null, 'created' => '2026-01-03 10:00:00', 'modified' => '2026-01-03 10:00:00'],
        ];
        parent::init();
    }
}
