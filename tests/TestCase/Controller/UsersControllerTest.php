<?php
declare(strict_types=1);

namespace App\Test\TestCase\Controller;

/**
 * Login e direcionamento por perfil.
 */
class UsersControllerTest extends AppIntegrationTestCase
{
    public function testHomeIsLoginForm(): void
    {
        $this->get('/');
        $this->assertResponseOk();
        $this->assertResponseContains('name="email"');
        $this->assertResponseContains('name="password"');
        $this->assertResponseContains('Entrar');
    }

    public function testAdminLoginGoesToDashboard(): void
    {
        $this->post('/', ['email' => 'admin@test.com', 'password' => 'senha1234']);
        $this->assertRedirect('/dashboard');
    }

    public function testPodologaLoginGoesToAnamnese(): void
    {
        $this->post('/', ['email' => 'A@TEST.com', 'password' => 'senha1234']);
        $this->assertRedirect('/anamnese');
    }

    public function testWrongPassword(): void
    {
        $this->post('/', ['email' => 'a@test.com', 'password' => 'errada']);
        $this->assertResponseOk();
        $this->assertFlashMessage('E-mail ou senha incorretos. Confira e tente de novo.');
    }

    public function testInactiveUserCannotLogin(): void
    {
        $this->post('/', ['email' => 'a2@test.com', 'password' => 'senha1234']);
        $this->assertResponseOk();
        $this->assertSession(null, 'Auth');
    }

    public function testUserOfInactiveTenantCannotLogin(): void
    {
        $this->post('/', ['email' => 'c@test.com', 'password' => 'senha1234']);
        $this->assertResponseOk();
        $this->assertSession(null, 'Auth');
    }

    public function testLoginWithoutCsrfIsRejected(): void
    {
        $this->_csrfToken = false;
        $this->post('/', ['email' => 'a@test.com', 'password' => 'senha1234']);
        $this->assertResponseCode(403);
    }

    public function testProtectedAreasRequireLogin(): void
    {
        $this->get('/anamnese');
        $this->assertRedirect('/');
        $this->get('/dashboard');
        $this->assertRedirect('/');
    }

    public function testLogout(): void
    {
        $this->loginAs(2);
        $this->post('/sair');
        $this->assertRedirect('/');
        $this->assertSession(null, 'Auth');
    }

    public function testDeactivatedUserIsKickedOutOfExistingSession(): void
    {
        $this->loginAs(2);
        $users = $this->fetchTable('Users');
        $u = $users->get(2);
        $u->active = false;
        $users->saveOrFail($u);
        $this->get('/anamnese');
        $this->assertRedirect('/');
        $this->assertFlashMessage('Seu acesso está desativado. Fale com o suporte do Podoficha.');
    }

    public function testRolesCannotCrossAreas(): void
    {
        $this->loginAs(2);
        $this->get('/dashboard');
        $this->assertRedirect('/anamnese');
        $this->get('/dashboard/consultorios');
        $this->assertRedirect('/anamnese');

        $this->loginAs(1);
        $this->get('/anamnese');
        $this->assertRedirect('/dashboard');
        $this->get('/anamnese/clientes/1');
        $this->assertRedirect('/dashboard');
    }

    public function testAdminLoginOnTemporaryDomainStaysOnThatDomain(): void
    {
        $temp = 'sterling-seashell-camel-37.hostingersite.com';
        \Cake\Core\Configure::write('debug', false);
        \Cake\Core\Configure::write('App.fullBaseUrl', 'https://podoficha.com.br');
        \Cake\Core\Configure::write('App.allowedHosts', $temp);
        \Cake\Routing\Router::fullBaseUrl('https://podoficha.com.br');
        $this->configRequest(['environment' => ['HTTP_HOST' => $temp, 'HTTPS' => 'on', 'SERVER_PORT' => 443]]);
        $this->post('/', ['email' => 'admin@test.com', 'password' => 'senha1234']);
        $this->assertRedirect('https://' . $temp . '/dashboard');
    }

    public function testUnknownHostIsRejectedInProduction(): void
    {
        \Cake\Core\Configure::write('debug', false);
        \Cake\Core\Configure::write('App.fullBaseUrl', 'https://podoficha.com.br');
        \Cake\Core\Configure::write('App.allowedHosts', 'sterling-seashell-camel-37.hostingersite.com');
        $this->configRequest(['environment' => ['HTTP_HOST' => 'evil.example.com']]);
        $this->get('/');
        $this->assertResponseCode(400);
    }
}
