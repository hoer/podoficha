<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * Atendimentos / evolução do tratamento.
 */
class AppointmentsTable extends Table
{
    public const PROCEDURES = [
        'Podoprofilaxia (limpeza completa)',
        'Corte técnico de unhas',
        'Tratamento de unha encravada (onicocriptose)',
        'Órtese / correção de unha',
        'Tratamento de micose de unha (onicomicose)',
        'Remoção de calos e calosidades',
        'Tratamento de fissuras',
        'Tratamento de verruga plantar',
        'Laserterapia',
        'Curativo',
        'Reflexologia / hidratação',
        'Avaliação / retorno',
    ];

    public function initialize(array $config): void
    {
        parent::initialize($config);
        $this->setTable('appointments');
        $this->addBehavior('Timestamp');
        $this->addBehavior('TenantScope');
        $this->belongsTo('Clients', ['joinType' => 'INNER']);
        $this->belongsTo('Users');
        $this->hasMany('Photos', ['foreignKey' => 'appointment_id', 'dependent' => false]);
    }

    public function validationDefault(Validator $validator): Validator
    {
        return $validator
            ->integer('client_id')
            ->requirePresence('client_id', 'create')
            ->requirePresence('date', 'create', 'Informe a data.')
            ->date('date', ['ymd'], 'Data inválida.')
            ->notEmptyDate('date', 'Informe a data.')
            ->scalar('procedure_name')
            ->maxLength('procedure_name', 255)
            ->requirePresence('procedure_name', 'create', 'Escolha ou escreva o procedimento.')
            ->notEmptyString('procedure_name', 'Escolha ou escreva o procedimento.')
            ->allowEmptyString('notes');
    }

    public function buildRules(RulesChecker $rules): RulesChecker
    {
        $rules->add($rules->existsIn(['client_id'], 'Clients', 'Cliente não encontrado.'));

        return $rules;
    }
}
