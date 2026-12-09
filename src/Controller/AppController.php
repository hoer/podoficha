<?php
declare(strict_types=1);

namespace App\Controller;

use Cake\Controller\Controller;
use Cake\Event\EventInterface;
use Cake\Http\Response;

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

    public function beforeFilter(EventInterface $event): ?Response
    {
        parent::beforeFilter($event);

        if ($this->request->getAttribute('accountBlocked')) {
            $this->Authentication->logout();
            $this->Flash->error('Seu acesso está desativado. Fale com o suporte do Podoficha.');

            return $this->redirect('/');
        }
        $this->set('currentUser', $this->currentUser());

        return null;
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
