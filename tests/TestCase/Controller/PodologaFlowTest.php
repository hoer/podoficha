<?php
declare(strict_types=1);

namespace App\Test\TestCase\Controller;

use App\Anamnesis\Template;
use App\Storage\PrivateStorage;
use App\Tenant\TenantContext;

/**
 * Fluxos principais da podóloga.
 */
class PodologaFlowTest extends AppIntegrationTestCase
{
    public function testClientCrud(): void
    {
        $this->loginAs(2);
        $this->post('/anamnese/clientes/novo', ['name' => '', 'cpf' => '123']);
        $this->assertResponseOk();
        $this->assertResponseContains('Informe o nome do cliente.');
        $this->assertResponseContains('CPF inválido.');

        $this->post('/anamnese/clientes/novo', ['name' => 'Carla', 'phone' => '11977776666', 'birth_date' => '1990-05-01', 'cpf' => '52998224725']);
        $this->assertResponseCode(302);
        TenantContext::set(1);
        $client = $this->fetchTable('Clients')->find()->where(['name' => 'Carla'])->firstOrFail();
        $this->assertSame('529.982.247-25', $client->cpf);

        $this->put('/anamnese/clientes/' . $client->id . '/editar', ['name' => 'Carla Souza']);
        $this->assertRedirect('/anamnese/clientes/' . $client->id);

        $this->get('/anamnese/clientes/' . $client->id);
        $this->assertResponseContains('Carla Souza');

        $this->post('/anamnese/clientes/' . $client->id . '/apagar');
        $this->assertRedirect('/anamnese');
        TenantContext::set(1);
        $this->assertFalse($this->fetchTable('Clients')->exists(['id' => $client->id]));
    }

    public function testAnamnesisWizard(): void
    {
        $this->loginAs(2);
        $this->post('/anamnese/clientes/2/nova-ficha');
        TenantContext::set(1);
        $a = $this->fetchTable('Anamneses')->find()->where(['client_id' => 2])->firstOrFail();
        $this->assertRedirect('/anamnese/fichas/' . $a->id . '/etapa/1');

        $this->get('/anamnese/fichas/' . $a->id . '/etapa/1');
        $this->assertResponseOk();
        $this->assertResponseContains('Queixa principal');

        $this->post('/anamnese/fichas/' . $a->id . '/etapa/2', ['diabetes' => 'sim', 'diabetes_detalhe' => 'Tipo 2', 'go' => 'next']);
        $this->assertRedirect('/anamnese/fichas/' . $a->id . '/etapa/3');

        $last = Template::count();
        $this->post('/anamnese/fichas/' . $a->id . '/etapa/' . $last, ['observacoes' => 'ok', 'go' => 'finish']);
        $this->assertRedirect('/anamnese/fichas/' . $a->id);

        TenantContext::set(1);
        $a = $this->fetchTable('Anamneses')->get($a->id);
        $this->assertSame('concluida', $a->status);
        $this->assertSame('sim', $a->answers['diabetes']);

        $this->get('/anamnese/fichas/' . $a->id);
        $this->assertResponseContains('Diabetes: Tipo 2');
        $this->get('/anamnese/fichas/' . $a->id . '/imprimir');
        $this->assertResponseOk();
        $this->assertResponseContains('Ficha de Anamnese');

        $this->get('/anamnese/fichas/' . $a->id . '/etapa/99');
        $this->assertResponseCode(404);
    }

    public function testAppointment(): void
    {
        $this->loginAs(2);
        $this->post('/anamnese/clientes/1/novo-atendimento', ['date' => '2026-02-01', 'procedures' => ['Curativo', 'Inventado'], 'procedure_other' => 'Spray']);
        $this->assertResponseCode(302);
        TenantContext::set(1);
        $ap = $this->fetchTable('Appointments')->find()->where(['date' => '2026-02-01'])->firstOrFail();
        $this->assertSame('Curativo; Spray', $ap->procedure_name);
        $this->assertSame(1, $ap->tenant_id);
    }

    public function testConsentRequiresAgreementAndSignature(): void
    {
        $this->loginAs(2);
        $png = $this->pngDataUrl();
        $this->post('/anamnese/clientes/1/termo', ['signer_name' => 'Alice', 'signature' => $png]);
        $this->assertResponseOk();
        $this->assertFlashMessage('É preciso marcar “Li e concordo” para assinar.');

        $this->post('/anamnese/clientes/1/termo', ['signer_name' => 'Alice', 'agree' => '1', 'signature' => 'data:image/png;base64,AAAA']);
        $this->assertFlashMessage('Assinatura inválida.');

        $this->post('/anamnese/clientes/1/termo', ['signer_name' => 'Alice', 'agree' => '1', 'signature' => $png]);
        $this->assertRedirect('/anamnese/clientes/1');
        TenantContext::set(1);
        $c = $this->fetchTable('Consents')->find()->where(['client_id' => 1])->firstOrFail();
        $this->assertNotEmpty($c->signed_at);
        $this->assertSame(64, strlen($c->signature_hash));
        $this->assertStringContainsString('LGPD', $c->term_text);

        $this->get('/anamnese/termos/' . $c->id . '/assinatura');
        $this->assertResponseOk();
        $this->assertContentType('image/png');
        PrivateStorage::delete(1, 'signatures', $c->signature_file);
    }

    private function pngDataUrl(): string
    {
        $i = imagecreatetruecolor(50, 20);
        ob_start();
        imagepng($i);

        return 'data:image/png;base64,' . base64_encode((string)ob_get_clean());
    }
}
