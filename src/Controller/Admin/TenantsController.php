<?php
declare(strict_types=1);

namespace App\Controller\Admin;

use Cake\Http\Response;

/**
 * CRUD de consultórios (tenants).
 */
class TenantsController extends AppController
{
    public function index(): void
    {
        $q = trim((string)$this->request->getQuery('q'));
        $query = $this->fetchTable('Tenants')->find()->orderBy(['Tenants.name' => 'ASC']);
        if ($q !== '') {
            $query->where(['OR' => ['Tenants.name LIKE' => "%$q%", 'Tenants.email LIKE' => "%$q%"]]);
        }
        $tenants = $this->paginate($query, ['limit' => 25]);
        $clientCounts = $this->fetchTable('Clients')->find('all', skipTenant: true)
            ->select(['tenant_id', 'total' => 'COUNT(*)'])
            ->groupBy(['tenant_id'])
            ->all()
            ->combine('tenant_id', 'total')
            ->toArray();
        $this->set(compact('tenants', 'q', 'clientCounts'));
    }

    public function view(int $id): void
    {
        $tenant = $this->fetchTable('Tenants')->get($id, contain: [
            'Users' => ['sort' => ['Users.name' => 'ASC']],
        ]);
        $stats = [
            'clients' => $this->fetchTable('Clients')->find('all', skipTenant: true)->where(['tenant_id' => $id])->count(),
            'anamneses' => $this->fetchTable('Anamneses')->find('all', skipTenant: true)->where(['tenant_id' => $id])->count(),
            'appointments' => $this->fetchTable('Appointments')->find('all', skipTenant: true)->where(['tenant_id' => $id])->count(),
        ];
        $this->set(compact('tenant', 'stats'));
    }

    public function add(): ?Response
    {
        $table = $this->fetchTable('Tenants');
        $tenant = $table->newEmptyEntity();
        if ($this->request->is('post')) {
            $tenant = $table->patchEntity($tenant, $this->request->getData());
            if ($table->save($tenant)) {
                $this->Flash->success('Consultório criado. Agora crie o acesso da podóloga.');

                return $this->redirect(['controller' => 'Users', 'action' => 'add', $tenant->id]);
            }
            $this->Flash->error('Confira os campos destacados.');
        }
        $this->set(compact('tenant'));

        return null;
    }

    public function edit(int $id): ?Response
    {
        $table = $this->fetchTable('Tenants');
        $tenant = $table->get($id);
        if ($this->request->is(['post', 'put', 'patch'])) {
            $tenant = $table->patchEntity($tenant, $this->request->getData());
            if ($table->save($tenant)) {
                $this->Flash->success('Consultório atualizado.');

                return $this->redirect(['action' => 'view', $id]);
            }
            $this->Flash->error('Confira os campos destacados.');
        }
        $this->set(compact('tenant'));

        return null;
    }

    public function toggle(int $id): Response
    {
        $this->request->allowMethod(['post']);
        $table = $this->fetchTable('Tenants');
        $tenant = $table->get($id);
        $tenant->active = !$tenant->active;
        $table->saveOrFail($tenant);
        $this->Flash->success($tenant->active ? 'Consultório ativado.' : 'Consultório desativado. Ninguém dele consegue entrar.');

        return $this->redirect(['action' => 'view', $id]);
    }
}
