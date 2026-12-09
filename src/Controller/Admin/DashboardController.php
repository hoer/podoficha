<?php
declare(strict_types=1);

namespace App\Controller\Admin;

/**
 * Painel do super admin: visão geral de todos os consultórios.
 */
class DashboardController extends AppController
{
    public function index(): void
    {
        $tenants = $this->fetchTable('Tenants');
        $users = $this->fetchTable('Users');
        // Contagens globais: o admin não tem tenant, então usamos skipTenant explicitamente.
        $counts = [
            'tenants' => $tenants->find()->count(),
            'tenantsActive' => $tenants->find()->where(['active' => true])->count(),
            'podologas' => $users->find()->where(['role' => 'podologa'])->count(),
            'clients' => $this->fetchTable('Clients')->find('all', skipTenant: true)->count(),
            'anamneses' => $this->fetchTable('Anamneses')->find('all', skipTenant: true)->count(),
            'appointments' => $this->fetchTable('Appointments')->find('all', skipTenant: true)->count(),
        ];
        $recentTenants = $tenants->find()->orderBy(['Tenants.created' => 'DESC'])->limit(5)->all();
        $this->set(compact('counts', 'recentTenants'));
    }
}
