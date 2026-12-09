<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\Database\Schema\TableSchemaInterface;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * Fichas de anamnese. As respostas ficam em JSON (coluna answers),
 * seguindo o modelo definido em App\Anamnesis\Template.
 */
class AnamnesesTable extends Table
{
    public function initialize(array $config): void
    {
        parent::initialize($config);
        $this->setTable('anamneses');
        $this->setEntityClass(\App\Model\Entity\Anamnesis::class);
        $this->addBehavior('Timestamp');
        $this->addBehavior('TenantScope');
        $this->belongsTo('Clients', ['joinType' => 'INNER']);
        $this->belongsTo('Users');
        $this->hasMany('Photos', ['foreignKey' => 'anamnesis_id', 'dependent' => false]);
    }

    public function getSchema(): TableSchemaInterface
    {
        $schema = parent::getSchema();
        $schema->setColumnType('answers', 'json');

        return $schema;
    }

    public function validationDefault(Validator $validator): Validator
    {
        return $validator
            ->integer('client_id')
            ->requirePresence('client_id', 'create')
            ->inList('status', ['rascunho', 'concluida']);
    }

    public function buildRules(RulesChecker $rules): RulesChecker
    {
        // existsIn usa o ClientsTable com escopo de tenant: impede ligar a ficha a cliente de outro consultório.
        $rules->add($rules->existsIn(['client_id'], 'Clients', 'Cliente não encontrado.'));

        return $rules;
    }
}
