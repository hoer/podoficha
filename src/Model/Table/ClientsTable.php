<?php
declare(strict_types=1);

namespace App\Model\Table;

use App\Utility\Address;
use App\Utility\Cpf;
use ArrayObject;
use Cake\Event\EventInterface;
use Cake\I18n\Date;
use Cake\ORM\Query\SelectQuery;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * Clientes da podóloga. Isolados por tenant.
 */
class ClientsTable extends Table
{
    public function initialize(array $config): void
    {
        parent::initialize($config);
        $this->setTable('clients');
        $this->setDisplayField('name');
        $this->addBehavior('Timestamp');
        $this->addBehavior('TenantScope');
        $this->belongsTo('Tenants');
        $this->hasMany('Anamneses', ['dependent' => true, 'cascadeCallbacks' => true, 'sort' => ['Anamneses.created' => 'DESC']]);
        $this->hasMany('Appointments', ['dependent' => true, 'cascadeCallbacks' => true, 'sort' => ['Appointments.date' => 'DESC', 'Appointments.id' => 'DESC']]);
        $this->hasMany('Photos', ['dependent' => true, 'cascadeCallbacks' => true, 'sort' => ['Photos.created' => 'DESC']]);
        $this->hasMany('Consents', ['dependent' => true, 'cascadeCallbacks' => true, 'sort' => ['Consents.signed_at' => 'DESC']]);
    }

    public function beforeMarshal(EventInterface $event, ArrayObject $data): void
    {
        foreach (['name', 'phone', 'cpf', 'address', 'notes'] as $f) {
            if (isset($data[$f]) && is_string($data[$f])) {
                $data[$f] = trim($data[$f]);
            }
        }
        if (!empty($data['cpf'])) {
            $data['cpf'] = Cpf::format((string)$data['cpf']);
        }
        // Endereço em campos separados (formulário com busca por CEP).
        // Sem JavaScript os campos chegam soltos; com JavaScript chega também
        // o campo "address" já montado. Nos dois casos o servidor monta o texto.
        $parts = [];
        foreach (Address::FIELDS as $f) {
            $k = 'address_' . $f;
            if ($data->offsetExists($k)) {
                $parts[$f] = is_string($data[$k]) ? trim($data[$k]) : '';
                unset($data[$k]);
            }
        }
        if ($parts) {
            if (isset($parts['cep'])) {
                $parts['cep'] = Address::formatCep($parts['cep']);
            }
            if (isset($parts['uf'])) {
                $parts['uf'] = strtoupper($parts['uf']);
            }
            $data['address'] = Address::compose($parts);
            $data['_address_cep_invalid'] = !empty($parts['cep']) && !preg_match('/^\d{5}-\d{3}$/', $parts['cep']);
        }
    }

    /**
     * Busca por nome ou telefone (ignora pontuação do telefone).
     */
    public function findSearch(SelectQuery $query, string $q = ''): SelectQuery
    {
        $q = trim($q);
        if ($q === '') {
            return $query;
        }
        $or = ['Clients.name LIKE' => '%' . str_replace(['%', '_'], ['\%', '\_'], $q) . '%'];
        $digits = preg_replace('/\D+/', '', $q);
        if ($digits !== '' && strlen($digits) >= 3) {
            $or[] = $query->expr()->like(
                $query->expr("REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(Clients.phone, '(', ''), ')', ''), '-', ''), ' ', ''), '+', '')"),
                '%' . $digits . '%',
                'string',
            );
            $or['Clients.cpf LIKE'] = '%' . $q . '%';
        }

        return $query->where(['OR' => $or]);
    }

    public function validationDefault(Validator $validator): Validator
    {
        return $validator
            ->scalar('name')
            ->maxLength('name', 150, 'Use no máximo 150 caracteres.')
            ->requirePresence('name', 'create', 'Informe o nome do cliente.')
            ->notEmptyString('name', 'Informe o nome do cliente.')
            ->scalar('phone')
            ->maxLength('phone', 30)
            ->allowEmptyString('phone')
            ->add('phone', 'digits', [
                'rule' => fn($v) => strlen((string)preg_replace('/\D+/', '', (string)$v)) >= 10,
                'message' => 'Telefone incompleto. Ex.: (11) 98888-7777',
            ])
            ->date('birth_date', ['ymd'], 'Data inválida.')
            ->allowEmptyDate('birth_date')
            ->add('birth_date', 'past', [
                'rule' => fn($v) => (new Date($v)) <= Date::today(),
                'message' => 'A data de nascimento não pode ser no futuro.',
            ])
            ->allowEmptyString('cpf')
            ->add('cpf', 'cpf', ['rule' => fn($v) => Cpf::isValid((string)$v), 'message' => 'CPF inválido.'])
            ->scalar('address')
            ->maxLength('address', 255)
            ->allowEmptyString('address')
            ->add('address', 'cep', [
                'rule' => fn($v, $context) => empty($context['data']['_address_cep_invalid']),
                'message' => 'CEP incompleto. Use 8 números, ex.: 01001-000.',
            ])
            ->scalar('notes')
            ->allowEmptyString('notes');
    }

    public function buildRules(RulesChecker $rules): RulesChecker
    {
        return $rules;
    }
}
