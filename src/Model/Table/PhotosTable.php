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
 * Fotos dos pés. Os arquivos ficam fora do webroot (PrivateStorage)
 * e só são entregues pelo PhotosController depois da checagem de tenant.
 */
class PhotosTable extends Table
{
    public function initialize(array $config): void
    {
        parent::initialize($config);
        $this->setTable('photos');
        $this->addBehavior('Timestamp', ['events' => ['Model.beforeSave' => ['created' => 'new']]]);
        $this->addBehavior('TenantScope');
        $this->belongsTo('Clients', ['joinType' => 'INNER']);
        $this->belongsTo('Anamneses', ['foreignKey' => 'anamnesis_id']);
        $this->belongsTo('Appointments');
    }

    public function validationDefault(Validator $validator): Validator
    {
        return $validator
            ->integer('client_id')
            ->requirePresence('client_id', 'create')
            ->allowEmptyString('foot')
            ->inList('foot', ['esquerdo', 'direito', 'ambos'], 'Escolha o pé.')
            ->allowEmptyString('caption')
            ->maxLength('caption', 255);
    }

    public function buildRules(RulesChecker $rules): RulesChecker
    {
        $rules->add($rules->existsIn(['client_id'], 'Clients', 'Cliente não encontrado.'));
        $rules->add($rules->existsIn(['anamnesis_id'], 'Anamneses', 'Ficha não encontrada.'), ['allowNullableNulls' => true]);
        $rules->add($rules->existsIn(['appointment_id'], 'Appointments', 'Atendimento não encontrado.'), ['allowNullableNulls' => true]);

        return $rules;
    }

    public function afterDelete(EventInterface $event, EntityInterface $entity): void
    {
        PrivateStorage::delete((int)$entity->get('tenant_id'), 'photos', (string)$entity->get('filename'));
    }
}
