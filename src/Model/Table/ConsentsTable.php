<?php
declare(strict_types=1);

namespace App\Model\Table;

use App\Storage\PrivateStorage;
use Cake\Datasource\EntityInterface;
use Cake\Event\EventInterface;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * Termos de consentimento (LGPD) assinados na tela.
 */
class ConsentsTable extends Table
{
    public function initialize(array $config): void
    {
        parent::initialize($config);
        $this->setTable('consents');
        $this->addBehavior('Timestamp', ['events' => ['Model.beforeSave' => ['created' => 'new']]]);
        $this->addBehavior('TenantScope');
        $this->belongsTo('Clients', ['joinType' => 'INNER']);
        $this->belongsTo('Users');
    }

    public function validationDefault(Validator $validator): Validator
    {
        return $validator
            ->requirePresence('client_id', 'create')
            ->requirePresence('signer_name', 'create', 'Informe o nome de quem assina.')
            ->notEmptyString('signer_name', 'Informe o nome de quem assina.')
            ->maxLength('signer_name', 150)
            ->notEmptyString('term_text')
            ->notEmptyString('signature_file')
            ->notEmptyString('signature_hash');
    }

    public function buildRules(RulesChecker $rules): RulesChecker
    {
        $rules->add($rules->existsIn(['client_id'], 'Clients', 'Cliente não encontrado.'));

        return $rules;
    }

    public function afterDelete(EventInterface $event, EntityInterface $entity): void
    {
        PrivateStorage::delete((int)$entity->get('tenant_id'), 'signatures', (string)$entity->get('signature_file'));
    }
}
