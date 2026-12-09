<?php
declare(strict_types=1);

namespace App\Model\Behavior;

use App\Tenant\TenantContext;
use App\Tenant\TenantViolationException;
use ArrayObject;
use Cake\Datasource\EntityInterface;
use Cake\Event\EventInterface;
use Cake\ORM\Behavior;
use Cake\ORM\Query\SelectQuery;

/**
 * Isolamento multi-tenant.
 *
 * - Toda consulta (find, contain, exists, get...) recebe automaticamente
 *   `tenant_id = <tenant do usuário logado>`.
 * - Sem tenant definido a consulta não retorna nada (fail-closed), a não ser
 *   que seja chamada explicitamente com a opção `skipTenant: true`
 *   (usado apenas no painel do super admin para contagens globais).
 * - Ao salvar, o tenant_id é preenchido sozinho e não pode ser trocado.
 * - Ao apagar, só é permitido apagar registros do próprio tenant.
 */
class TenantScopeBehavior extends Behavior
{
    protected array $_defaultConfig = [
        'field' => 'tenant_id',
    ];

    public function beforeFind(EventInterface $event, SelectQuery $query, ArrayObject $options, bool $primary): void
    {
        if (!empty($options['skipTenant'])) {
            return;
        }
        $field = $this->_table->aliasField($this->getConfig('field'));
        $tenantId = TenantContext::get();
        if ($tenantId === null) {
            // Fail-closed: sem tenant, nenhum dado.
            $query->where(['1 = 0']);

            return;
        }
        $query->where([$field => $tenantId]);
    }

    public function beforeMarshal(EventInterface $event, ArrayObject $data, ArrayObject $options): void
    {
        // Nunca aceitar tenant_id vindo do formulário.
        unset($data[$this->getConfig('field')]);
    }

    public function beforeSave(EventInterface $event, EntityInterface $entity, ArrayObject $options): void
    {
        $field = $this->getConfig('field');
        $tenantId = TenantContext::get();
        if ($tenantId === null) {
            if (!empty($options['skipTenant']) && $entity->get($field)) {
                return;
            }
            throw new TenantViolationException('Nenhum consultório ativo para gravar dados.');
        }
        if ($entity->isNew()) {
            if ($entity->get($field) !== null && (int)$entity->get($field) !== $tenantId) {
                throw new TenantViolationException('Tentativa de gravar dados em outro consultório.');
            }
            $entity->set($field, $tenantId);

            return;
        }
        $original = $entity->getOriginal($field);
        if ((int)$original !== $tenantId || (int)$entity->get($field) !== $tenantId) {
            throw new TenantViolationException('Tentativa de alterar dados de outro consultório.');
        }
    }

    public function beforeDelete(EventInterface $event, EntityInterface $entity, ArrayObject $options): void
    {
        $field = $this->getConfig('field');
        $tenantId = TenantContext::get();
        if ($tenantId === null || (int)$entity->get($field) !== $tenantId) {
            throw new TenantViolationException('Tentativa de apagar dados de outro consultório.');
        }
    }
}
