<?php
declare(strict_types=1);

namespace App\Controller\Admin;

use App\Controller\AppController as BaseController;
use Cake\Event\EventInterface;

/**
 * Base do painel do super admin (/dashboard).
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
        if ($user->role !== 'admin') {
            $this->Flash->error('Você não tem acesso a essa área.');
            $this->stopWithRedirect($event, '/anamnese');

            return;
        }
        $this->viewBuilder()->setLayout('admin');
    }
}
