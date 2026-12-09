<?php
declare(strict_types=1);

namespace App\Controller;

use Cake\Event\EventInterface;
use Cake\Http\Response;
use Cake\I18n\DateTime;

/**
 * Login e logout. A página inicial (/) é somente o formulário de login.
 */
class UsersController extends AppController
{
    public function beforeFilter(EventInterface $event): ?Response
    {
        $this->Authentication->allowUnauthenticated(['login', 'logout']);

        return parent::beforeFilter($event);
    }

    public function login(): ?Response
    {
        $this->request->allowMethod(['get', 'post']);
        $this->viewBuilder()->setLayout('login');

        $result = $this->Authentication->getResult();
        if ($result !== null && $result->isValid()) {
            /** @var \App\Model\Entity\User $identity */
            $identity = $this->Authentication->getIdentity()->getOriginalData();
            if ($this->request->is('post')) {
                // Nova sessão a cada login (evita fixação de sessão).
                $this->request->getSession()->renew();
                $users = $this->fetchTable('Users');
                $users->updateAll(['last_login' => DateTime::now()], ['id' => $identity->id]);
            }

            return $this->redirect($identity->role === 'admin' ? '/dashboard' : '/anamnese');
        }

        if ($this->request->is('post')) {
            $this->Flash->error('E-mail ou senha incorretos. Confira e tente de novo.');
        }

        return null;
    }

    public function logout(): Response
    {
        $this->request->allowMethod(['post', 'get']);
        $this->Authentication->logout();

        return $this->redirect('/');
    }
}
