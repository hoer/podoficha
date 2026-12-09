<?php
declare(strict_types=1);

namespace App\Controller\Admin;

use Cake\Http\Response;

/**
 * Contas de acesso das podólogas (e de outros admins).
 */
class UsersController extends AppController
{
    public function index(): void
    {
        $q = trim((string)$this->request->getQuery('q'));
        $query = $this->fetchTable('Users')->find()->contain(['Tenants'])->orderBy(['Users.name' => 'ASC']);
        if ($q !== '') {
            $query->where(['OR' => ['Users.name LIKE' => "%$q%", 'Users.email LIKE' => "%$q%"]]);
        }
        $users = $this->paginate($query, ['limit' => 25]);
        $this->set(compact('users', 'q'));
    }

    /**
     * Cria um acesso de podóloga para um consultório.
     */
    public function add(?int $tenantId = null): ?Response
    {
        $usersTable = $this->fetchTable('Users');
        $tenants = $this->fetchTable('Tenants');
        $user = $usersTable->newEmptyEntity();
        $tenant = $tenantId ? $tenants->get($tenantId) : null;

        if ($this->request->is('post')) {
            $data = $this->request->getData();
            $user = $usersTable->patchEntity($user, $data);
            // Pelo consultório só se cria podóloga; super admin só pela tela geral de usuários.
            $role = $tenant === null && ($data['role'] ?? 'podologa') === 'admin' ? 'admin' : 'podologa';
            $user->role = $role;
            $user->tenant_id = $role === 'admin' ? null : ($tenant?->id ?? ((int)($data['tenant_id'] ?? 0) ?: null));
            if ($usersTable->save($user)) {
                $this->Flash->success('Acesso criado. Passe o e-mail e a senha para a pessoa.');

                return $tenant
                    ? $this->redirect(['controller' => 'Tenants', 'action' => 'view', $tenant->id])
                    : $this->redirect(['action' => 'index']);
            }
            $this->Flash->error('Confira os campos destacados.');
        }
        $tenantList = $tenants->find('list')->orderBy(['name' => 'ASC'])->toArray();
        $suggestedPassword = $this->generatePassword();
        $this->set(compact('user', 'tenant', 'tenantList', 'suggestedPassword'));

        return null;
    }

    public function edit(int $id): ?Response
    {
        $usersTable = $this->fetchTable('Users');
        $user = $usersTable->get($id, contain: ['Tenants']);
        if ($this->request->is(['post', 'put', 'patch'])) {
            $data = $this->request->getData();
            unset($data['password']);
            $user = $usersTable->patchEntity($user, $data, ['fields' => ['name', 'email']]);
            if ($usersTable->save($user)) {
                $this->Flash->success('Dados atualizados.');

                return $this->redirect($user->tenant_id
                    ? ['controller' => 'Tenants', 'action' => 'view', $user->tenant_id]
                    : ['action' => 'index']);
            }
            $this->Flash->error('Confira os campos destacados.');
        }
        $this->set(compact('user'));

        return null;
    }

    public function toggle(int $id): Response
    {
        $this->request->allowMethod(['post']);
        $usersTable = $this->fetchTable('Users');
        $user = $usersTable->get($id);
        if ($user->id === $this->currentUser()?->id) {
            $this->Flash->error('Você não pode desativar o seu próprio acesso.');

            return $this->redirect($this->referer(['action' => 'index'], true));
        }
        $user->active = !$user->active;
        $usersTable->saveOrFail($user);
        $this->Flash->success($user->active ? 'Acesso ativado.' : 'Acesso desativado.');

        return $this->redirect($this->referer(['action' => 'index'], true));
    }

    /**
     * Redefine a senha: o admin digita uma nova ou usa a sugerida.
     */
    public function resetPassword(int $id): ?Response
    {
        $usersTable = $this->fetchTable('Users');
        $user = $usersTable->get($id, contain: ['Tenants']);
        if ($this->request->is(['post', 'put'])) {
            $data = $this->request->getData();
            $user = $usersTable->patchEntity($user, [
                'password' => $data['password'] ?? '',
                'password_confirm' => $data['password'] ?? '',
            ], ['validate' => 'password']);
            if (!$user->getErrors() && $usersTable->save($user)) {
                $this->Flash->success('Senha alterada para: ' . $data['password'] . ' — anote e passe para ' . $user->name . '.');

                return $this->redirect($user->tenant_id
                    ? ['controller' => 'Tenants', 'action' => 'view', $user->tenant_id]
                    : ['action' => 'index']);
            }
            $this->Flash->error('Não foi possível alterar a senha.');
        }
        $suggestedPassword = $this->generatePassword();
        $this->set(compact('user', 'suggestedPassword'));

        return null;
    }

    /**
     * Senha fácil de ditar por telefone, ex.: "pe-azul-4827".
     */
    private function generatePassword(): string
    {
        $words = ['pe', 'unha', 'sol', 'mar', 'flor', 'lua', 'rio', 'casa', 'azul', 'verde', 'doce', 'leve'];
        $a = $words[random_int(0, count($words) - 1)];
        $b = $words[random_int(0, count($words) - 1)];

        return $a . '-' . $b . '-' . random_int(1000, 9999);
    }
}
