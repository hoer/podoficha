<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * @property int $id
 * @property int $client_id
 * @property array|null $answers
 * @property string $status
 */
class Anamnesis extends Entity
{
    protected array $_accessible = [
        'client_id' => true,
        'answers' => true,
        'status' => true,
        'completed' => true,
        'template' => true,
    ];

    /**
     * Garante que as respostas sempre sejam um array.
     *
     * @param mixed $value Valor bruto
     * @return array<string, mixed>
     */
    protected function _getAnswers(mixed $value): array
    {
        if (is_string($value)) {
            $value = json_decode($value, true);
        }

        return is_array($value) ? $value : [];
    }

    public function answer(string $name, mixed $default = null): mixed
    {
        $answers = $this->answers ?? [];

        return $answers[$name] ?? $default;
    }
}
