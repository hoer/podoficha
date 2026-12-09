<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

class ClientsFixture extends TestFixture
{
    public function init(): void
    {
        $base = ['birth_date' => '1970-01-01', 'cpf' => null, 'address' => null, 'notes' => null, 'created' => '2026-01-01 10:00:00', 'modified' => '2026-01-01 10:00:00'];
        $this->records = [
            ['id' => 1, 'tenant_id' => 1, 'name' => 'Alice do A', 'phone' => '(11) 91111-1111'] + $base,
            ['id' => 2, 'tenant_id' => 1, 'name' => 'Arnaldo do A', 'phone' => '(11) 92222-2222'] + $base,
            ['id' => 3, 'tenant_id' => 2, 'name' => 'Bruna do B', 'phone' => '(11) 93333-3333'] + $base,
            ['id' => 4, 'tenant_id' => 2, 'name' => 'Alice do B', 'phone' => '(11) 91111-9999'] + $base,
        ];
        parent::init();
    }
}
