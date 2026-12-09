<?php
declare(strict_types=1);

namespace App\Controller\Anamnese;

use Cake\I18n\Date;

/**
 * Tela inicial da podóloga: busca rápida, clientes recentes e botão "Novo cliente".
 */
class DashboardController extends AppController
{
    public function index(): void
    {
        $clients = $this->fetchTable('Clients');
        $recent = $clients->find()
            ->orderBy(['Clients.modified' => 'DESC'])
            ->limit(8)
            ->all();
        $today = $this->fetchTable('Appointments')->find()
            ->contain(['Clients'])
            ->where(['Appointments.date' => Date::today()])
            ->orderBy(['Appointments.id' => 'DESC'])
            ->all();
        $totalClients = $clients->find()->count();
        $this->set(compact('recent', 'today', 'totalClients'));
    }
}
