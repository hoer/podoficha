<?php
declare(strict_types=1);

use Authentication\PasswordHasher\DefaultPasswordHasher;
use Migrations\BaseSeed;

/**
 * Dados iniciais do Podoficha.
 *
 *   bin/cake migrations seed
 *
 * Cria (somente se ainda não existirem):
 *  - Super admin:  admin@podoficha.com.br / Admin@2026
 *  - Consultório demo "Podologia Demo" com a podóloga
 *                  podologa@demo.com.br / Demo@2026
 *  - Alguns clientes de exemplo, uma ficha de anamnese e atendimentos.
 *
 * TROQUE AS SENHAS em produção (Painel admin → Usuários → Senha).
 */
class DatabaseSeed extends BaseSeed
{
    public function run(): void
    {
        $hasher = new DefaultPasswordHasher();
        $now = date('Y-m-d H:i:s');

        // Super admin
        if (!$this->fetchRow("SELECT id FROM users WHERE email = 'admin@podoficha.com.br'")) {
            $this->insert('users', [
                'tenant_id' => null,
                'name' => 'Administrador Podoficha',
                'email' => 'admin@podoficha.com.br',
                'password' => $hasher->hash('Admin@2026'),
                'role' => 'admin',
                'active' => 1,
                'created' => $now,
                'modified' => $now,
            ]);
        }

        // Consultório demo
        $tenant = $this->fetchRow("SELECT id FROM tenants WHERE slug = 'podologia-demo'");
        if (!$tenant) {
            $this->insert('tenants', [
                'name' => 'Podologia Demo',
                'slug' => 'podologia-demo',
                'email' => 'contato@demo.com.br',
                'phone' => '(11) 3333-4444',
                'active' => 1,
                'created' => $now,
                'modified' => $now,
            ]);
            $tenant = $this->fetchRow("SELECT id FROM tenants WHERE slug = 'podologia-demo'");
        }
        $tenantId = (int)$tenant['id'];

        if (!$this->fetchRow("SELECT id FROM users WHERE email = 'podologa@demo.com.br'")) {
            $this->insert('users', [
                'tenant_id' => $tenantId,
                'name' => 'Ana Paula Souza',
                'email' => 'podologa@demo.com.br',
                'password' => $hasher->hash('Demo@2026'),
                'role' => 'podologa',
                'active' => 1,
                'created' => $now,
                'modified' => $now,
            ]);
        }
        $podologa = $this->fetchRow("SELECT id FROM users WHERE email = 'podologa@demo.com.br'");

        $existing = $this->fetchRow('SELECT COUNT(*) AS c FROM clients WHERE tenant_id = ' . $tenantId);
        if ((int)$existing['c'] > 0) {
            return;
        }

        $clients = [
            ['Maria Aparecida dos Santos', '(11) 98765-4321', '1958-03-14', null, 'Rua das Flores, 120 - Centro', 'Prefere atendimento pela manhã.'],
            ['José Carlos Oliveira', '(11) 99876-1234', '1962-11-02', '529.982.247-25', null, null],
            ['Juliana Ferreira Lima', '(11) 97654-9876', '1990-07-21', null, null, null],
            ['Antônio Pereira', '(11) 3456-7890', '1949-01-30', null, 'Av. Brasil, 1500 - apto 32', 'Diabético, vem com a filha.'],
            ['Fernanda Costa Ribeiro', '(11) 96543-2109', '1985-05-09', null, null, null],
        ];
        $i = 0;
        foreach ($clients as [$name, $phone, $birth, $cpf, $address, $notes]) {
            $ts = date('Y-m-d H:i:s', strtotime('-' . (count($clients) - $i++) . ' hours'));
            $this->insert('clients', [
                'tenant_id' => $tenantId,
                'name' => $name,
                'phone' => $phone,
                'birth_date' => $birth,
                'cpf' => $cpf,
                'address' => $address,
                'notes' => $notes,
                'created' => $ts,
                'modified' => $ts,
            ]);
        }

        $antonio = $this->fetchRow("SELECT id FROM clients WHERE tenant_id = $tenantId AND name = 'Antônio Pereira'");
        $maria = $this->fetchRow("SELECT id FROM clients WHERE tenant_id = $tenantId AND name = 'Maria Aparecida dos Santos'");

        $answers = [
            'queixa_principal' => 'Unha encravada no hálux direito, com dor ao calçar sapato fechado.',
            'tempo_queixa' => 'Semanas',
            'dor' => 'Moderada',
            'tratamento_anterior' => 'sim',
            'diabetes' => 'sim', 'diabetes_detalhe' => 'Tipo 2, controlada com metformina',
            'hipertensao' => 'sim',
            'circulatorio' => 'nao', 'circulatorio_detalhe' => '',
            'cardiopatia' => 'nao', 'cardiopatia_detalhe' => '',
            'marcapasso' => 'nao',
            'gestante' => 'nao',
            'alergias' => 'sim', 'alergias_detalhe' => 'Dipirona',
            'medicamentos' => 'sim', 'medicamentos_detalhe' => 'Metformina, losartana',
            'anticoagulante' => 'nao',
            'cirurgias' => 'nao', 'cirurgias_detalhe' => '',
            'fumante' => 'nao',
            'doencas_contagiosas' => 'nao', 'doencas_contagiosas_detalhe' => '',
            'cicatrizacao' => 'sim',
            'calcados' => ['Tênis', 'Sandália / chinelo'],
            'numero_calcado' => '41',
            'atividade_fisica' => 'sim', 'atividade_fisica_detalhe' => 'Caminhada 3x por semana',
            'horas_em_pe' => '2 a 4 horas',
            'meias' => 'Sempre',
            'unhas' => ['onicocriptose' => ['D'], 'onicomicose' => ['E', 'D']],
            'pele' => ['calosidades' => ['E', 'D'], 'fissuras' => ['E'], 'anidrose' => ['E', 'D']],
            'bromidrose' => 'nao',
            'hiperidrose' => 'nao',
            'sens_tatil' => ['E' => 'Diminuída', 'D' => 'Diminuída'],
            'sens_dolorosa' => ['E' => 'Normal', 'D' => 'Normal'],
            'sens_termica' => ['E' => 'Normal', 'D' => 'Diminuída'],
            'pulso' => ['E' => 'Presente', 'D' => 'Presente'],
            'temperatura' => ['E' => 'Frio', 'D' => 'Frio'],
            'edema' => [],
            'tipo_pisada' => ['E' => 'Pronada (para dentro)', 'D' => 'Pronada (para dentro)'],
            'tipo_pe' => ['E' => 'Normal', 'D' => 'Normal'],
            'deformidades' => ['hallux_valgus' => ['D']],
            'observacoes' => 'Paciente diabético: atenção redobrada com cortes. Orientado sobre hidratação diária.',
            'plano_tratamento' => 'Podoprofilaxia + espiculaectomia no hálux direito. Avaliar órtese.',
            'retorno' => '15 dias',
        ];
        $this->insert('anamneses', [
            'tenant_id' => $tenantId,
            'client_id' => (int)$antonio['id'],
            'user_id' => $podologa ? (int)$podologa['id'] : null,
            'template' => 'podologia_v1',
            'answers' => json_encode($answers, JSON_UNESCAPED_UNICODE),
            'status' => 'concluida',
            'completed' => $now,
            'created' => $now,
            'modified' => $now,
        ]);

        $this->insert('appointments', [
            [
                'tenant_id' => $tenantId,
                'client_id' => (int)$antonio['id'],
                'user_id' => $podologa ? (int)$podologa['id'] : null,
                'date' => date('Y-m-d', strtotime('-15 days')),
                'procedure_name' => 'Podoprofilaxia (limpeza completa); Tratamento de unha encravada (onicocriptose)',
                'notes' => 'Espícula removida. Curativo feito. Orientado a usar calçado aberto.',
                'created' => $now,
                'modified' => $now,
            ],
            [
                'tenant_id' => $tenantId,
                'client_id' => (int)$antonio['id'],
                'user_id' => $podologa ? (int)$podologa['id'] : null,
                'date' => date('Y-m-d'),
                'procedure_name' => 'Avaliação / retorno',
                'notes' => 'Sem dor, boa cicatrização.',
                'created' => $now,
                'modified' => $now,
            ],
            [
                'tenant_id' => $tenantId,
                'client_id' => (int)$maria['id'],
                'user_id' => $podologa ? (int)$podologa['id'] : null,
                'date' => date('Y-m-d', strtotime('-7 days')),
                'procedure_name' => 'Remoção de calos e calosidades',
                'notes' => 'Calosidade plantar no antepé. Hidratação indicada.',
                'created' => $now,
                'modified' => $now,
            ],
        ]);
    }
}
