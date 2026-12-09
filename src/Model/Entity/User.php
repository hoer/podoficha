<?php
declare(strict_types=1);

namespace App\Model\Entity;

use ArrayAccess;
use Authentication\IdentityInterface;
use Authentication\PasswordHasher\DefaultPasswordHasher;
use Cake\ORM\Entity;

/**
 * @property int $id
 * @property int|null $tenant_id
 * @property string $name
 * @property string $email
 * @property string $role
 * @property bool $active
 * @property \App\Model\Entity\Tenant|null $tenant
 */
class User extends Entity implements IdentityInterface
{
    protected array $_accessible = [
        'name' => true,
        'email' => true,
        'password' => true,
        'password_confirm' => true,
        'active' => true,
        // tenant_id e role NÃO são preenchidos por formulário (definidos no controller).
    ];

    protected array $_hidden = ['password'];

    protected function _setPassword(?string $password): ?string
    {
        if ($password === null || $password === '') {
            return $this->password ?? null;
        }

        return (new DefaultPasswordHasher())->hash($password);
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function getIdentifier(): array|string|int|null
    {
        return $this->id;
    }

    public function getOriginalData(): ArrayAccess|array
    {
        return $this;
    }
}
