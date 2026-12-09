<?php
declare(strict_types=1);

namespace App\Utility;

class Cpf
{
    public static function digits(string $cpf): string
    {
        return (string)preg_replace('/\D+/', '', $cpf);
    }

    public static function isValid(string $cpf): bool
    {
        $c = self::digits($cpf);
        if (strlen($c) !== 11 || preg_match('/^(\d)\1{10}$/', $c)) {
            return false;
        }
        for ($t = 9; $t < 11; $t++) {
            $d = 0;
            for ($i = 0; $i < $t; $i++) {
                $d += (int)$c[$i] * (($t + 1) - $i);
            }
            $d = ((10 * $d) % 11) % 10;
            if ((int)$c[$t] !== $d) {
                return false;
            }
        }

        return true;
    }

    public static function format(string $cpf): string
    {
        $c = self::digits($cpf);
        if (strlen($c) !== 11) {
            return $cpf;
        }

        return substr($c, 0, 3) . '.' . substr($c, 3, 3) . '.' . substr($c, 6, 3) . '-' . substr($c, 9, 2);
    }
}
