<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Authentication\PasswordHasher\DefaultPasswordHasher;
use Cake\TestSuite\Fixture\TestFixture;

/**
 * Senha de todos: senha1234
 */
class UsersFixture extends TestFixture
{
    public function init(): void
    {
        $hash = (new DefaultPasswordHasher())->hash('senha1234');
        $base = ['password' => $hash, 'last_login' => null, 'created' => '2026-01-01 10:00:00', 'modified' => '2026-01-01 10:00:00'];
        $this->records = [
            ['id' => 1, 'tenant_id' => null, 'name' => 'Super Admin', 'email' => 'admin@test.com', 'role' => 'admin', 'active' => 1] + $base,
            ['id' => 2, 'tenant_id' => 1, 'name' => 'Podóloga A', 'email' => 'a@test.com', 'role' => 'podologa', 'active' => 1] + $base,
            ['id' => 3, 'tenant_id' => 2, 'name' => 'Podóloga B', 'email' => 'b@test.com', 'role' => 'podologa', 'active' => 1] + $base,
            ['id' => 4, 'tenant_id' => 1, 'name' => 'Podóloga A Inativa', 'email' => 'a2@test.com', 'role' => 'podologa', 'active' => 0] + $base,
            ['id' => 5, 'tenant_id' => 3, 'name' => 'Podóloga do Inativo', 'email' => 'c@test.com', 'role' => 'podologa', 'active' => 1] + $base,
        ];
        parent::init();
    }
}
