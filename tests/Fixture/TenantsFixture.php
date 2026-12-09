<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

class TenantsFixture extends TestFixture
{
    public function init(): void
    {
        $this->records = [
            ['id' => 1, 'name' => 'Consultório A', 'slug' => 'consultorio-a', 'email' => 'a@a.com', 'phone' => null, 'document' => null, 'active' => 1, 'created' => '2026-01-01 10:00:00', 'modified' => '2026-01-01 10:00:00'],
            ['id' => 2, 'name' => 'Consultório B', 'slug' => 'consultorio-b', 'email' => 'b@b.com', 'phone' => null, 'document' => null, 'active' => 1, 'created' => '2026-01-01 10:00:00', 'modified' => '2026-01-01 10:00:00'],
            ['id' => 3, 'name' => 'Consultório Inativo', 'slug' => 'inativo', 'email' => null, 'phone' => null, 'document' => null, 'active' => 0, 'created' => '2026-01-01 10:00:00', 'modified' => '2026-01-01 10:00:00'],
        ];
        parent::init();
    }
}
