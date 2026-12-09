<?php
declare(strict_types=1);

namespace App\Middleware;

use App\Tenant\TenantContext;
use Cake\ORM\Locator\LocatorAwareTrait;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Server\MiddlewareInterface;
use Psr\Http\Server\RequestHandlerInterface;

/**
 * Define o tenant da requisição a partir do usuário logado.
 *
 * O usuário é recarregado do banco a cada requisição, assim uma conta ou
 * consultório desativado perde o acesso imediatamente.
 * O resultado fica no atributo `currentUser` da requisição
 * (null = não logado ou conta bloqueada).
 */
class TenantMiddleware implements MiddlewareInterface
{
    use LocatorAwareTrait;

    public function process(ServerRequestInterface $request, RequestHandlerInterface $handler): ResponseInterface
    {
        TenantContext::clear();
        $currentUser = null;
        $blocked = false;

        $identity = $request->getAttribute('identity');
        if ($identity !== null) {
            /** @var \App\Model\Table\UsersTable $users */
            $users = $this->fetchTable('Users');
            $user = $users->find()
                ->contain(['Tenants'])
                ->where(['Users.id' => $identity->getIdentifier()])
                ->first();

            if ($user === null || !$user->active || ($user->tenant !== null && !$user->tenant->active)) {
                $blocked = true;
            } elseif ($user->role === 'podologa') {
                if ($user->tenant_id === null) {
                    $blocked = true;
                } else {
                    TenantContext::set((int)$user->tenant_id);
                    $currentUser = $user;
                }
            } else {
                $currentUser = $user;
            }
        }

        $request = $request
            ->withAttribute('currentUser', $currentUser)
            ->withAttribute('accountBlocked', $blocked);

        try {
            return $handler->handle($request);
        } finally {
            TenantContext::clear();
        }
    }
}
