<?php
declare(strict_types=1);

namespace App\Controller\Admin;

use App\Controller\AppController as BaseController;
use Cake\Event\EventInterface;
use Cake\Http\Response;

/**
 * Base do painel do super admin (/dashboard).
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
        if ($user->role !== 'admin') {
            $this->Flash->error('Você não tem acesso a essa área.');

            return $this->redirect('/anamnese');
        }
        $this->viewBuilder()->setLayout('admin');

        return null;
    }
}
