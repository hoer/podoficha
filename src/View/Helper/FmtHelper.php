<?php
declare(strict_types=1);

namespace App\View\Helper;

use Cake\I18n\Date;
use Cake\I18n\DateTime;
use Cake\View\Helper;

/**
 * Formatação em português (datas, telefone...).
 */
class FmtHelper extends Helper
{
    public function date(mixed $date, string $format = 'dd/MM/yyyy'): string
    {
        if ($date instanceof Date) {
            return (string)$date->i18nFormat($format, 'pt_BR');
        }
        if ($date instanceof DateTime) {
            return (string)$date->i18nFormat($format, 'America/Sao_Paulo', 'pt_BR');
        }

        return '';
    }

    public function longDate(mixed $date): string
    {
        return $this->date($date, "d 'de' MMMM 'de' y");
    }

    public function dateTime(mixed $date): string
    {
        if ($date instanceof DateTime) {
            return (string)$date->i18nFormat("dd/MM/yyyy 'às' HH:mm", 'America/Sao_Paulo', 'pt_BR');
        }

        return '';
    }

    /**
     * "Hoje", "Ontem" ou a data.
     */
    public function relativeDay(mixed $date): string
    {
        if (!$date instanceof Date && !$date instanceof DateTime) {
            return '';
        }
        $d = new Date($date->format('Y-m-d'));
        $today = Date::today();
        if ($d->equals($today)) {
            return 'Hoje';
        }
        if ($d->equals($today->subDays(1))) {
            return 'Ontem';
        }

        return $this->date($d);
    }

    public function phone(?string $phone): string
    {
        $d = preg_replace('/\D+/', '', (string)$phone);
        if (strlen((string)$d) === 11) {
            return sprintf('(%s) %s-%s', substr($d, 0, 2), substr($d, 2, 5), substr($d, 7));
        }
        if (strlen((string)$d) === 10) {
            return sprintf('(%s) %s-%s', substr($d, 0, 2), substr($d, 2, 4), substr($d, 6));
        }

        return (string)$phone;
    }
}
