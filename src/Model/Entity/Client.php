<?php
declare(strict_types=1);

namespace App\Model\Entity;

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
