<?php
declare(strict_types=1);

namespace App\Controller\Anamnese;

use Authentication\PasswordHasher\DefaultPasswordHasher;
use Cake\Http\Response;

/**
 * "Minha conta": a podóloga troca a própria senha.
 */
class AccountController extends AppController
{
    public function index(): ?Response
    {
        $users = $this->fetchTable('Users');
        $user = $users->get($this->currentUser()->id);
        if ($this->request->is(['post', 'put'])) {
            $current = (string)$this->request->getData('current_password');
            if (!(new DefaultPasswordHasher())->check($current, (string)$user->password)) {
                $this->Flash->error('A senha atual não confere.');
            } else {
                $user = $users->patchEntity($user, [
                    'password' => $this->request->getData('password'),
                    'password_confirm' => $this->request->getData('password_confirm'),
                ], ['validate' => 'password']);
                if (!$user->getErrors() && $users->save($user)) {
                    $this->Flash->success('Senha alterada!');

                    return $this->redirect('/anamnese');
                }
                $this->Flash->error('Não foi possível trocar a senha. Veja os campos em vermelho.');
            }
        }
        $this->set(compact('user'));

        return null;
    }
}
