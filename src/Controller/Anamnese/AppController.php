<?php
declare(strict_types=1);

namespace App\Controller\Anamnese;

use App\Controller\AppController as BaseController;
use App\Tenant\TenantContext;
use Cake\Event\EventInterface;
use Cake\Http\Response;

/**
 * Base do painel da podóloga (/anamnese). Tudo aqui é filtrado pelo tenant.
 */
class AppController extends BaseController
{
    public function beforeFilter(EventInterface $event): ?Response
    {
        $response = parent::beforeFilter($event);
        if ($response !== null) {
            return $response;
        }
        $user = $this->currentUser();
        if ($user === null) {
            return $this->redirect('/');
        }
        if ($user->role !== 'podologa' || !TenantContext::has()) {
            $this->Flash->error('Essa área é das podólogas. Use o painel administrativo.');

            return $this->redirect('/dashboard');
        }
        $this->set('tenant', $user->tenant);

        return null;
    }

    /**
     * Busca um cliente do tenant atual (404 se for de outro consultório).
     */
    protected function getClient(int|string $id): \App\Model\Entity\Client
    {
        return $this->fetchTable('Clients')->get((int)$id);
    }
}
