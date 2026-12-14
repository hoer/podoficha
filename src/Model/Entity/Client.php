<?php
declare(strict_types=1);

namespace App\Model\Entity;

use App\Utility\Address;
use Cake\I18n\Date;
use Cake\ORM\Entity;

/**
 * @property int $id
 * @property int $tenant_id
 * @property string $name
 * @property string|null $phone
 * @property \Cake\I18n\Date|null $birth_date
 */
class Client extends Entity
{
    protected array $_accessible = [
        'name' => true,
        'phone' => true,
        'birth_date' => true,
        'cpf' => true,
        'address' => true,
        'notes' => true,
    ];

    /**
     * Partes do endereço (cep, logradouro, numero, complemento, bairro, cidade, uf).
     *
     * @return array<string, string>
     */
    protected function _getAddressParts(): array
    {
        return Address::parse($this->address ?? null);
    }

    /**
     * Endereço com o CEP no formato 00000-000, para exibir.
     */
    protected function _getAddressDisplay(): string
    {
        $s = trim((string)($this->address ?? ''));

        $parts = Address::parse($s);
        if ($parts['cep'] !== '') {
            // Endereço montado pelo formulário: troca os " - " por " · " na exibição.
            $s = Address::compose($parts);
            $s = str_replace(' - ', ' · ', $s);
        }

        return (string)preg_replace('/\bCEP\s*(\d{5})-?(\d{3})\b/', "CEP\u{00A0}$1\u{2011}$2", $s);
        return $s;
    }

    protected function _getAge(): ?int
    {
        $birth = $this->birth_date ?? null;
        if (!$birth instanceof Date) {
            return null;
        }

        return $birth->diffInYears(Date::today());
    }

    protected function _getInitials(): string
    {
        $parts = preg_split('/\s+/', trim((string)$this->name)) ?: [];
        $first = mb_substr($parts[0] ?? '', 0, 1);
        $last = count($parts) > 1 ? mb_substr((string)end($parts), 0, 1) : '';

        return mb_strtoupper($first . $last);
    }

    /**
     * Link para abrir conversa no WhatsApp (Brasil).
     */
    protected function _getWhatsappUrl(): ?string
    {
        $d = preg_replace('/\D+/', '', (string)$this->phone);
        if (strlen((string)$d) < 10) {
            return null;
        }
        if (strlen((string)$d) <= 11) {
            $d = '55' . $d;
        }

        return 'https://wa.me/' . $d;
    }
}
