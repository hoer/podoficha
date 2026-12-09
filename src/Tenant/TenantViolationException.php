<?php
declare(strict_types=1);

namespace App\Tenant;

use Cake\Http\Exception\ForbiddenException;

/**
 * Lançada quando alguém tenta gravar ou apagar dados de outro consultório.
 */
class TenantViolationException extends ForbiddenException
{
}
