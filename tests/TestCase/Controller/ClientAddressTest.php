<?php
declare(strict_types=1);

namespace App\Test\TestCase\Controller;

use App\Tenant\TenantContext;

/**
 * Endereço do cliente com CEP primeiro e campos separados.
 */
class ClientAddressTest extends AppIntegrationTestCase
{
    private const FULL = 'Praça da Sé, 100, Apto 5 - Sé - São Paulo/SP - CEP 01001-000';

    public function testFormShowsCepFirst(): void
    {
        $this->loginAs(2);
        $this->get('/anamnese/clientes/novo');
        $this->assertResponseOk();
        $body = (string)$this->_response->getBody();
        $this->assertStringContainsString('data-address-cep', $body);
        $this->assertLessThan(strpos($body, 'name="address_logradouro"'), strpos($body, 'name="address_cep"'));
        $this->assertLessThan(strpos($body, 'name="address_numero"'), strpos($body, 'name="address_logradouro"'));
    }

    public function testCreateWithSeparateFields(): void
    {
        $this->loginAs(2);
        $this->post('/anamnese/clientes/novo', [
            'name' => 'Endereço Teste',
            'address_cep' => '01001000',
            'address_logradouro' => 'Praça da Sé',
            'address_numero' => '100',
            'address_complemento' => 'Apto 5',
            'address_bairro' => 'Sé',
            'address_cidade' => 'São Paulo',
            'address_uf' => 'SP',
            'address' => 'ignorado, o servidor remonta',
        ]);
        $this->assertResponseCode(302);
        TenantContext::set(1);
        $client = $this->fetchTable('Clients')->find()->where(['name' => 'Endereço Teste'])->firstOrFail();
        $this->assertSame(self::FULL, $client->address);

        $this->get('/anamnese/clientes/' . $client->id);
        $this->assertResponseContains(str_replace([' - ', 'CEP 01001-000'], [' · ', "CEP\u{00A0}01001\u{2011}000"], self::FULL));
        $this->get('/anamnese/clientes');
        $this->assertResponseContains(str_replace([' - ', 'CEP 01001-000'], [' · ', "CEP\u{00A0}01001\u{2011}000"], self::FULL));

        $this->get('/anamnese/clientes/' . $client->id . '/editar');
        $this->assertResponseOk();
        $this->assertResponseContains('value="01001-000"');
        $this->assertResponseContains('value="Praça da Sé"');
        $this->assertResponseContains('value="Apto 5"');
    }

    public function testEditKeepsLegacyAddressAndIncompleteCepIsRejected(): void
    {
        $this->loginAs(2);
        TenantContext::set(1);
        $table = $this->fetchTable('Clients');
        $table->updateAll(['address' => 'Rua das Flores, 120 - Centro'], ['id' => 1]);
        $client = $table->get(1);
        $legacy = (string)$client->address;
        $this->assertNotSame('', $legacy);

        // Abrir e salvar sem mexer mantém o endereço antigo.
        $this->get('/anamnese/clientes/' . $client->id . '/editar');
        $this->assertResponseContains('value="' . h($legacy) . '"');
        $this->put('/anamnese/clientes/' . $client->id . '/editar', [
            'name' => $client->name,
            'address_cep' => '',
            'address_logradouro' => $legacy,
            'address_numero' => '',
            'address_complemento' => '',
            'address_bairro' => '',
            'address_cidade' => '',
            'address_uf' => '',
        ]);
        $this->assertRedirect('/anamnese/clientes/' . $client->id);
        TenantContext::set(1);
        $this->assertSame($legacy, $this->fetchTable('Clients')->get($client->id)->address);

        $this->put('/anamnese/clientes/' . $client->id . '/editar', [
            'name' => $client->name,
            'address_cep' => '0100',
            'address_logradouro' => 'Rua X',
        ]);
        $this->assertResponseOk();
        $this->assertResponseContains('CEP incompleto');
    }
}
