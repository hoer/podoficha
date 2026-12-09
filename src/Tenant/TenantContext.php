<?php
declare(strict_types=1);

namespace App\Tenant;

/**
 * Guarda o consultório (tenant) da requisição atual.
 *
 * É preenchido pelo TenantMiddleware a partir do usuário logado e lido pelo
 * TenantScopeBehavior para filtrar todas as consultas automaticamente.
 */
final class TenantContext
{
    private static ?int $tenantId = null;

    public static function set(?int $tenantId): void
    {
        self::$tenantId = $tenantId;
    }

    public static function get(): ?int
    {
        return self::$tenantId;
    }

    public static function has(): bool
    {
        return self::$tenantId !== null;
    }

    public static function clear(): void
    {
        self::$tenantId = null;
    }

    /**
     * Executa um bloco de código como se estivesse logado em outro tenant.
     * Usado em seeds, comandos e testes.
     *
     * @template T
     * @param int $tenantId Tenant
     * @param callable():T $callback Código a executar
     * @return T
     */
    public static function runAs(int $tenantId, callable $callback): mixed
    {
        $previous = self::$tenantId;
        self::$tenantId = $tenantId;
        try {
            return $callback();
        } finally {
            self::$tenantId = $previous;
        }
    }
}
