<?php
declare(strict_types=1);

namespace App\Utility;

/**
 * Endereço do cliente.
 *
 * O banco guarda o endereço em um único campo de texto (clients.address).
 * O formulário mostra campos separados (CEP, rua, número, complemento, bairro,
 * cidade, UF) e aqui eles são juntados em um texto legível e separados de volta.
 *
 * Formato gerado (partes vazias são omitidas):
 *   Rua Exemplo, 123, Apto 4 - Centro - São Paulo/SP - CEP 01001-000
 */
class Address
{
    public const FIELDS = ['cep', 'logradouro', 'numero', 'complemento', 'bairro', 'cidade', 'uf'];

    public const UFS = [
        'AC', 'AL', 'AP', 'AM', 'BA', 'CE', 'DF', 'ES', 'GO', 'MA', 'MT', 'MS', 'MG',
        'PA', 'PB', 'PR', 'PE', 'PI', 'RJ', 'RN', 'RS', 'RO', 'RR', 'SC', 'SP', 'SE', 'TO',
    ];

    /**
     * 8 dígitos -> 00000-000. Outros valores voltam só com os dígitos.
     */
    public static function formatCep(?string $cep): string
    {
        $d = preg_replace('/\D+/', '', (string)$cep) ?? '';
        if (strlen($d) === 8) {
            return substr($d, 0, 5) . '-' . substr($d, 5);
        }

        return $d;
    }

    /**
     * Junta as partes em um texto único para gravar.
     *
     * @param array<string, mixed> $p
     */
    public static function compose(array $p): string
    {
        $g = fn(string $k): string => trim((string)($p[$k] ?? ''));
        $rua = implode(', ', array_filter([$g('logradouro'), $g('numero'), $g('complemento')], fn($v) => $v !== ''));
        $cidadeUf = $g('cidade') . ($g('uf') !== '' ? ($g('cidade') !== '' ? '/' : '') . strtoupper($g('uf')) : '');
        $cep = self::formatCep($g('cep'));
        $parts = array_filter([$rua, $g('bairro'), $cidadeUf, $cep !== '' ? 'CEP ' . $cep : ''], fn($v) => $v !== '');

        return implode(' - ', $parts);
    }

    /**
     * Separa o texto gravado nas partes do formulário.
     *
     * Endereços antigos, digitados livremente (sem CEP no fim), voltam inteiros
     * no campo "Rua", para nada se perder.
     *
     * @return array<string, string>
     */
    public static function parse(?string $address): array
    {
        $out = array_fill_keys(self::FIELDS, '');
        $s = trim((string)$address);
        if ($s === '') {
            return $out;
        }

        $segments = preg_split('/\s+-\s+/', $s) ?: [$s];
        $last = end($segments);
        if (!preg_match('/^CEP\s*(\d{5})-?(\d{3})$/i', (string)$last, $m)) {
            $out['logradouro'] = $s;

            return $out;
        }
        $out['cep'] = $m[1] . '-' . $m[2];
        array_pop($segments);

        if ($segments) {
            $tail = (string)end($segments);
            if (preg_match('#^(?:(.+)/)?([A-Za-z]{2})$#', $tail, $c) && in_array(strtoupper($c[2]), self::UFS, true)) {
                $out['cidade'] = trim($c[1] ?? '');
                $out['uf'] = strtoupper($c[2]);
                array_pop($segments);
            }
        }
        // Sobra: rua (pode ter " - " dentro) e, por último, o bairro.
        if (count($segments) >= 2) {
            $out['bairro'] = trim((string)array_pop($segments));
        } elseif (count($segments) === 1 && ($out['cidade'] !== '' || $out['uf'] !== '')) {
            // Um único pedaço antes da cidade: é a rua se tiver número/complemento
            // (vírgula) ou começar como logradouro; senão é o bairro.
            $only = trim((string)$segments[0]);
            $isStreet = str_contains($only, ', ')
                || preg_match('/^(rua|r\.|av|avenida|pra[cç]a|travessa|alameda|estrada|rodovia|rod\.|largo|viela|via|quadra|conjunto|setor|ch[aá]cara|s[ií]tio|fazenda|vila|beco|ladeira|passagem|servid[aã]o|parque|jardim|loteamento|residencial)\b/iu', $only);
            if (!$isStreet) {
                $out['bairro'] = $only;
                array_pop($segments);
            }
        }
        $rua = trim(implode(' - ', $segments));
        if ($rua !== '') {
            $bits = array_map('trim', explode(', ', $rua));
            $out['logradouro'] = array_shift($bits) ?? '';
            if ($bits && preg_match('/^(\d+\s*[\w\/\-]*|s\/?n\.?)$/iu', $bits[0])) {
                $out['numero'] = array_shift($bits);
            }
            $out['complemento'] = implode(', ', $bits);
        }

        return $out;
    }
}
