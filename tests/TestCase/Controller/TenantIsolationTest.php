<?php
declare(strict_types=1);

namespace App\Test\TestCase\Controller;

use App\Tenant\TenantContext;
use PHPUnit\Framework\Attributes\DataProvider;

/**
 * A podóloga do consultório A nunca vê nem altera dados do consultório B.
 */
class TenantIsolationTest extends AppIntegrationTestCase
{
    public function testDashboardAndListShowOnlyOwnClients(): void
    {
        $this->loginAs(2);
        $this->get('/anamnese');
        $this->assertResponseOk();
        $this->assertResponseContains('Alice do A');
        $this->assertResponseNotContains('Bruna do B');
        $this->assertResponseNotContains('Alice do B');

        $this->get('/anamnese/clientes?q=Alice');
        $this->assertResponseContains('Alice do A');
        $this->assertResponseNotContains('Alice do B');

        $this->get('/anamnese/clientes?q=93333');
        $this->assertResponseNotContains('Bruna do B');
    }

    /**
     * @return array<string, array{0: string}>
     */
    public static function foreignUrls(): array
    {
        return [
            'cliente' => ['/anamnese/clientes/3'],
            'editar cliente' => ['/anamnese/clientes/3/editar'],
            'ficha' => ['/anamnese/fichas/2'],
            'etapa da ficha' => ['/anamnese/fichas/2/etapa/1'],
            'imprimir ficha' => ['/anamnese/fichas/2/imprimir'],
            'novo atendimento' => ['/anamnese/clientes/3/novo-atendimento'],
            'editar atendimento' => ['/anamnese/atendimentos/2/editar'],
            'nova foto' => ['/anamnese/clientes/3/fotos/nova'],
            'ver foto' => ['/anamnese/fotos/2'],
            'arquivo da foto' => ['/anamnese/fotos/2/arquivo'],
            'termo' => ['/anamnese/clientes/3/termo'],
            'ver termo' => ['/anamnese/termos/1'],
            'assinatura' => ['/anamnese/termos/1/assinatura'],
        ];
    }

    #[DataProvider('foreignUrls')]
    public function testForeignRecordsReturn404(string $url): void
    {
        $this->loginAs(2);
        $this->get($url);
        $this->assertResponseCode(404);
        $this->assertResponseNotContains('Segredo' . ' do B');
    }

    public function testCannotEditForeignClient(): void
    {
        $this->loginAs(2);
        $this->put('/anamnese/clientes/3/editar', ['name' => 'Hackeado']);
        $this->assertResponseCode(404);
        TenantContext::set(2);
        $this->assertSame('Bruna do B', $this->fetchTable('Clients')->get(3)->name);
    }

    public function testCannotDeleteForeignRecords(): void
    {
        $this->loginAs(2);
        $this->post('/anamnese/clientes/3/apagar');
        $this->assertResponseCode(404);
        $this->post('/anamnese/fichas/2/apagar');
        $this->assertResponseCode(404);
        $this->post('/anamnese/atendimentos/2/apagar');
        $this->assertResponseCode(404);
        $this->post('/anamnese/fotos/2/apagar');
        $this->assertResponseCode(404);
        TenantContext::set(2);
        $this->assertTrue($this->fetchTable('Clients')->exists(['id' => 3]));
        $this->assertTrue($this->fetchTable('Anamneses')->exists(['id' => 2]));
        $this->assertTrue($this->fetchTable('Photos')->exists(['id' => 2]));
    }

    public function testCannotCreateAnamnesisForForeignClient(): void
    {
        $this->loginAs(2);
        $this->post('/anamnese/clientes/3/nova-ficha');
        $this->assertResponseCode(404);
    }

    public function testNewClientAlwaysBelongsToLoggedTenant(): void
    {
        $this->loginAs(2);
        $this->post('/anamnese/clientes/novo', ['name' => 'Cliente Novo', 'tenant_id' => 2, 'phone' => '(11) 95555-5555']);
        $this->assertResponseCode(302);
        TenantContext::clear();
        $client = $this->fetchTable('Clients')->find('all', skipTenant: true)->where(['name' => 'Cliente Novo'])->firstOrFail();
        $this->assertSame(1, $client->tenant_id);
    }

    public function testOtherTenantSeesItsOwnData(): void
    {
        $this->loginAs(3);
        $this->get('/anamnese/clientes/3');
        $this->assertResponseOk();
        $this->assertResponseContains('Bruna do B');
        $this->get('/anamnese/clientes/1');
        $this->assertResponseCode(404);
    }
}
