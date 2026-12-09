<?php
declare(strict_types=1);

namespace App\Controller\Anamnese;

use App\Controller\AppController as BaseController;
use App\Model\Entity\Client;
use App\Tenant\TenantContext;
use Cake\Event\EventInterface;

/**
 * Base do painel da podóloga (/anamnese). Tudo aqui é filtrado pelo tenant.
 */
class AppController extends BaseController
{
    public function beforeFilter(EventInterface $event): void
    {
        parent::beforeFilter($event);
        if ($event->isStopped()) {
            return;
        }
        $user = $this->currentUser();
        if ($user === null) {
            $this->stopWithRedirect($event, '/');

            return;
        }
        if ($user->role !== 'podologa' || !TenantContext::has()) {
            $this->Flash->error('Essa área é das podólogas. Use o painel administrativo.');
            $this->stopWithRedirect($event, '/dashboard');

            return;
        }
        $this->set('tenant', $user->tenant);
    }

    /**
     * Busca um cliente do tenant atual (404 se for de outro consultório).
     */
    protected function getClient(int|string $id): Client
    {
        return $this->fetchTable('Clients')->get((int)$id);
    }
}
