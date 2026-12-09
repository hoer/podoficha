<?php
declare(strict_types=1);

namespace App\Controller;

use Cake\Controller\Controller;
use Cake\Event\EventInterface;

/**
 * Controller base.
 *
 * @property \Authentication\Controller\Component\AuthenticationComponent $Authentication
 */
class AppController extends Controller
{
    public function initialize(): void
    {
        parent::initialize();
        $this->loadComponent('Flash');
        $this->loadComponent('Authentication.Authentication');
    }

    public function beforeFilter(EventInterface $event): void
    {
        parent::beforeFilter($event);

        if ($this->request->getAttribute('accountBlocked')) {
            $this->Authentication->logout();
            $this->Flash->error('Seu acesso está desativado. Fale com o suporte do Podoficha.');
            $this->stopWithRedirect($event, '/');

            return;
        }
        $this->set('currentUser', $this->currentUser());
    }

    /**
     * Interrompe a requisição no beforeFilter com um redirecionamento.
     */
    protected function stopWithRedirect(EventInterface $event, string|array $url): void
    {
        $event->setResult($this->redirect($url));
        $event->stopPropagation();
    }

    /**
     * Usuário logado recarregado do banco pelo TenantMiddleware.
     */
    protected function currentUser(): ?\App\Model\Entity\User
    {
        return $this->request->getAttribute('currentUser');
    }

    /**
     * Para onde cada perfil vai depois do login.
     */
    protected function homeFor(?\App\Model\Entity\User $user): string
    {
        if ($user === null) {
            return '/';
        }

        return $user->role === 'admin' ? '/dashboard' : '/anamnese';
    }
}
