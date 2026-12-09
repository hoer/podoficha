<?php
declare(strict_types=1);

namespace App\Test\TestCase\Controller;

use Authentication\PasswordHasher\DefaultPasswordHasher;

/**
 * Painel do super admin.
 */
class AdminFlowTest extends AppIntegrationTestCase
{
    public function testDashboardCounts(): void
    {
        $this->loginAs(1);
        $this->get('/dashboard');
        $this->assertResponseOk();
        $this->assertResponseContains('Visão geral');
        $this->assertResponseContains('Consultório A');
    }

    public function testCreateTenantAndPodologa(): void
    {
        $this->loginAs(1);
        $this->post('/dashboard/consultorios/novo', ['name' => 'Novo Espaço Pés']);
        $tenant = $this->fetchTable('Tenants')->find()->where(['name' => 'Novo Espaço Pés'])->firstOrFail();
        $this->assertSame('novo-espaco-pes', $tenant->slug);
        $this->assertRedirect('/dashboard/usuarios/novo/' . $tenant->id);

        $this->post('/dashboard/usuarios/novo/' . $tenant->id, ['name' => 'Nova', 'email' => 'nova@test.com', 'password' => 'senha5678', 'role' => 'admin']);
        $this->assertRedirect('/dashboard/consultorios/' . $tenant->id);
        $user = $this->fetchTable('Users')->find()->where(['email' => 'nova@test.com'])->firstOrFail();
        $this->assertSame('podologa', $user->role, 'Criar pelo consultório sempre gera podóloga');
        $this->assertSame($tenant->id, $user->tenant_id);
        $this->assertNotSame('senha5678', $user->password);

        $this->get('/dashboard/consultorios/' . $tenant->id);
        $this->assertResponseContains('nova@test.com');
    }

    public function testToggleAndResetPassword(): void
    {
        $this->loginAs(1);
        $this->post('/dashboard/usuarios/2/ativar');
        $this->assertResponseCode(302);
        $this->assertFalse($this->fetchTable('Users')->get(2)->active);

        $this->put('/dashboard/usuarios/3/senha', ['password' => 'curta']);
        $this->assertResponseOk();
        $this->put('/dashboard/usuarios/3/senha', ['password' => 'nova-senha-99']);
        $this->assertRedirect('/dashboard/consultorios/2');
        $this->assertTrue((new DefaultPasswordHasher())->check('nova-senha-99', $this->fetchTable('Users')->get(3)->password));

        $this->post('/dashboard/consultorios/2/ativar');
        $this->assertFalse($this->fetchTable('Tenants')->get(2)->active);
    }

    public function testAdminCannotDeactivateSelf(): void
    {
        $this->loginAs(1);
        $this->post('/dashboard/usuarios/1/ativar');
        $this->assertTrue($this->fetchTable('Users')->get(1)->active);
    }
}
