<?php
declare(strict_types=1);

namespace App\Model\Table;

use ArrayObject;
use Cake\Event\EventInterface;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Utility\Text;
use Cake\Validation\Validator;

/**
 * Consultórios (tenants). Gerenciados somente pelo super admin.
 */
class TenantsTable extends Table
{
    public function initialize(array $config): void
    {
        parent::initialize($config);
        $this->setTable('tenants');
        $this->setDisplayField('name');
        $this->addBehavior('Timestamp');
        $this->hasMany('Users');
        $this->hasMany('Clients');
    }

    public function beforeMarshal(EventInterface $event, ArrayObject $data): void
    {
        if (empty($data['slug']) && !empty($data['name'])) {
            $data['slug'] = strtolower(Text::slug((string)$data['name']));
        }
    }

    public function validationDefault(Validator $validator): Validator
    {
        return $validator
            ->scalar('name')
            ->maxLength('name', 150, 'Use no máximo 150 caracteres.')
            ->requirePresence('name', 'create', 'Informe o nome do consultório.')
            ->notEmptyString('name', 'Informe o nome do consultório.')
            ->scalar('slug')
            ->maxLength('slug', 80)
            ->regex('slug', '/^[a-z0-9-]+$/', 'Use apenas letras minúsculas, números e hífen.')
            ->email('email', false, 'E-mail inválido.')
            ->allowEmptyString('email')
            ->allowEmptyString('phone')
            ->allowEmptyString('document')
            ->boolean('active');
    }

    public function buildRules(RulesChecker $rules): RulesChecker
    {
        $rules->add($rules->isUnique(['slug'], 'Já existe um consultório com esse identificador.'));

        return $rules;
    }
}
