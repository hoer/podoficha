<?php
declare(strict_types=1);

namespace App\Model\Table;

use ArrayObject;
use Cake\Event\EventInterface;
use Cake\ORM\Query\SelectQuery;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * Usuários: super admin (tenant_id NULL) e podólogas (tenant_id obrigatório).
 */
class UsersTable extends Table
{
    public const ROLE_ADMIN = 'admin';
    public const ROLE_PODOLOGA = 'podologa';

    public function initialize(array $config): void
    {
        parent::initialize($config);
        $this->setTable('users');
        $this->setDisplayField('name');
        $this->addBehavior('Timestamp');
        $this->belongsTo('Tenants');
    }

    /**
     * Usado pelo login: só usuários ativos de consultórios ativos.
     */
    public function findActiveForLogin(SelectQuery $query): SelectQuery
    {
        return $query
            ->contain(['Tenants'])
            ->where([
                'Users.active' => true,
                'OR' => ['Users.tenant_id IS' => null, 'Tenants.active' => true],
            ]);
    }

    public function beforeMarshal(EventInterface $event, ArrayObject $data): void
    {
        if (isset($data['email'])) {
            $data['email'] = mb_strtolower(trim((string)$data['email']));
        }
    }

    public function validationDefault(Validator $validator): Validator
    {
        return $validator
            ->scalar('name')
            ->maxLength('name', 150)
            ->requirePresence('name', 'create', 'Informe o nome.')
            ->notEmptyString('name', 'Informe o nome.')
            ->requirePresence('email', 'create', 'Informe o e-mail.')
            ->notEmptyString('email', 'Informe o e-mail.')
            ->email('email', false, 'E-mail inválido.')
            ->requirePresence('password', 'create', 'Informe uma senha.')
            ->notEmptyString('password', 'Informe uma senha.', 'create')
            ->allowEmptyString('password', null, 'update')
            ->minLength('password', 8, 'A senha precisa ter pelo menos 8 caracteres.')
            ->inList('role', [self::ROLE_ADMIN, self::ROLE_PODOLOGA], 'Perfil inválido.')
            ->boolean('active');
    }

    public function validationPassword(Validator $validator): Validator
    {
        return $validator
            ->requirePresence('password', true, 'Informe a nova senha.')
            ->notEmptyString('password', 'Informe a nova senha.')
            ->minLength('password', 8, 'A senha precisa ter pelo menos 8 caracteres.')
            ->requirePresence('password_confirm', true, 'Repita a nova senha.')
            ->sameAs('password_confirm', 'password', 'As senhas não são iguais.');
    }

    public function buildRules(RulesChecker $rules): RulesChecker
    {
        $rules->add($rules->isUnique(['email'], 'Este e-mail já está em uso.'));
        $rules->add($rules->existsIn(['tenant_id'], 'Tenants', 'Consultório inválido.'));
        $rules->add(function ($user) {
            if ($user->role === self::ROLE_PODOLOGA) {
                return !empty($user->tenant_id);
            }

            return true;
        }, 'tenantRequired', ['errorField' => 'tenant_id', 'message' => 'A podóloga precisa estar ligada a um consultório.']);

        return $rules;
    }
}
