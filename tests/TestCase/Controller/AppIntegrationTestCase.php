<?php
declare(strict_types=1);

namespace App\Test\TestCase\Controller;

use App\Tenant\TenantContext;
use Cake\TestSuite\IntegrationTestTrait;
use Cake\TestSuite\TestCase;

/**
 * Base dos testes de integração (HTTP).
 */
abstract class AppIntegrationTestCase extends TestCase
{
    use IntegrationTestTrait;

    protected array $fixtures = [
        'app.Tenants', 'app.Users', 'app.Clients', 'app.Anamneses', 'app.Appointments', 'app.Photos', 'app.Consents',
    ];

    protected function setUp(): void
    {
        parent::setUp();
        $this->enableCsrfToken();
        $this->enableRetainFlashMessages();
    }

    protected function tearDown(): void
    {
        TenantContext::clear();
        parent::tearDown();
    }

    protected function loginAs(int $userId): void
    {
        $user = $this->fetchTable('Users')->get($userId, contain: ['Tenants']);
        $this->session(['Auth' => $user]);
    }
}
