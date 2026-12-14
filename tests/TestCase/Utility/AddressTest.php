<?php
declare(strict_types=1);

namespace App\Test\TestCase\Utility;

use App\Utility\Address;
use Cake\TestSuite\TestCase;

class AddressTest extends TestCase
{
    public function testCompose(): void
    {
        $this->assertSame(
            'Praça da Sé, 100, lado ímpar - Sé - São Paulo/SP - CEP 01001-000',
            Address::compose(['cep' => '01001000', 'logradouro' => 'Praça da Sé', 'numero' => '100', 'complemento' => 'lado ímpar', 'bairro' => 'Sé', 'cidade' => 'São Paulo', 'uf' => 'sp']),
        );
        $this->assertSame('Rua A, 12 - CEP 13010-000', Address::compose(['cep' => '13010000', 'logradouro' => 'Rua A', 'numero' => '12']));
        $this->assertSame('Centro - Campinas/SP', Address::compose(['bairro' => 'Centro', 'cidade' => 'Campinas', 'uf' => 'SP']));
        $this->assertSame('', Address::compose([]));
    }

    public static function roundTripProvider(): array
    {
        return [
            [['cep' => '01001-000', 'logradouro' => 'Praça da Sé', 'numero' => '100', 'complemento' => 'lado ímpar', 'bairro' => 'Sé', 'cidade' => 'São Paulo', 'uf' => 'SP']],
            [['cep' => '01001-000', 'logradouro' => 'Praça da Sé', 'numero' => '', 'complemento' => '', 'bairro' => 'Sé', 'cidade' => 'São Paulo', 'uf' => 'SP']],
            [['cep' => '01001-000', 'logradouro' => 'Praça da Sé', 'numero' => '100', 'complemento' => '', 'bairro' => '', 'cidade' => 'São Paulo', 'uf' => 'SP']],
            [['cep' => '01001-000', 'logradouro' => 'Praça da Sé', 'numero' => '', 'complemento' => '', 'bairro' => '', 'cidade' => 'São Paulo', 'uf' => 'SP']],
            [['cep' => '01001-000', 'logradouro' => '', 'complemento' => '', 'numero' => '', 'bairro' => 'Sé', 'cidade' => 'São Paulo', 'uf' => 'SP']],
            [['cep' => '13010-000', 'logradouro' => 'Rua A - Fundos', 'numero' => 's/n', 'complemento' => 'Casa 2, fundos', 'bairro' => 'Centro', 'cidade' => 'Campinas', 'uf' => 'SP']],
            [['cep' => '13010-000', 'logradouro' => 'Rua A', 'numero' => '12B', 'complemento' => '', 'bairro' => '', 'cidade' => '', 'uf' => '']],
        ];
    }

    /**
     * @dataProvider roundTripProvider
     */
    public function testRoundTrip(array $parts): void
    {
        $stored = Address::compose($parts);
        $parsed = Address::parse($stored);
        $expected = [];
        foreach (Address::FIELDS as $f) {
            $expected[$f] = $parts[$f] ?? '';
        }
        $this->assertSame($expected, $parsed, $stored);
    }

    public function testLegacyAddressGoesToStreet(): void
    {
        $p = Address::parse('Rua das Flores, 120 - Centro');
        $this->assertSame('Rua das Flores, 120 - Centro', $p['logradouro']);
        $this->assertSame('', $p['cep']);
        $this->assertSame(Address::parse(null), Address::parse(''));
    }

    public function testFormatCep(): void
    {
        $this->assertSame('01001-000', Address::formatCep('01001000'));
        $this->assertSame('01001-000', Address::formatCep('01001-000'));
        $this->assertSame('0100', Address::formatCep('0100'));
    }
}
