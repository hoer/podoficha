<?php
declare(strict_types=1);

namespace App\Anamnesis;

/**
 * Modelo padrão da ficha de anamnese de podologia (podologia_v1).
 *
 * As respostas são gravadas em JSON na coluna anamneses.answers,
 * então dá para mudar/ampliar o modelo sem alterar o banco.
 *
 * Tipos de campo:
 * - yesno      : Sim / Não (opcional 'detail' => pergunta "Qual?")
 * - choice     : uma opção entre botões
 * - multi      : várias opções (marcar quantas quiser)
 * - sides      : lista de itens com botões Esquerdo / Direito
 * - sidechoice : uma opção para o pé esquerdo e outra para o direito
 * - text / textarea
 */
class Template
{
    public const NAME = 'podologia_v1';

    public const SIDES = ['E' => 'Esquerdo', 'D' => 'Direito'];

    /**
     * Respostas que merecem destaque (alerta) na ficha do cliente.
     */
    public const ALERTS = [
        'diabetes' => 'Diabetes',
        'circulatorio' => 'Problema circulatório',
        'cardiopatia' => 'Cardiopatia',
        'marcapasso' => 'Marcapasso',
        'alergias' => 'Alergia',
        'anticoagulante' => 'Usa anticoagulante',
        'gestante' => 'Gestante',
        'doencas_contagiosas' => 'Doença contagiosa',
        'cicatrizacao' => 'Problema de cicatrização',
        'hipertensao' => 'Hipertensão',
    ];

    /**
     * @return array<int, array<string, mixed>>
     */
    public static function steps(): array
    {
        return [
            [
                'key' => 'queixa',
                'title' => 'Queixa principal',
                'intro' => 'Por que o cliente veio hoje?',
                'fields' => [
                    ['name' => 'queixa_principal', 'type' => 'textarea', 'label' => 'O que está incomodando?', 'placeholder' => 'Ex.: unha encravada no dedão direito'],
                    ['name' => 'tempo_queixa', 'type' => 'choice', 'label' => 'Há quanto tempo?', 'options' => ['Dias', 'Semanas', 'Meses', 'Anos']],
                    ['name' => 'dor', 'type' => 'choice', 'label' => 'Sente dor?', 'options' => ['Não', 'Leve', 'Moderada', 'Forte']],
                    ['name' => 'tratamento_anterior', 'type' => 'yesno', 'label' => 'Já fez tratamento com podólogo antes?'],
                ],
            ],
            [
                'key' => 'saude1',
                'title' => 'Saúde (parte 1)',
                'intro' => 'Toque em Sim ou Não.',
                'fields' => [
                    ['name' => 'diabetes', 'type' => 'yesno', 'label' => 'Diabetes?', 'detail' => 'Tipo / está controlada?'],
                    ['name' => 'hipertensao', 'type' => 'yesno', 'label' => 'Pressão alta (hipertensão)?'],
                    ['name' => 'circulatorio', 'type' => 'yesno', 'label' => 'Problema de circulação (varizes, trombose)?', 'detail' => 'Qual?'],
                    ['name' => 'cardiopatia', 'type' => 'yesno', 'label' => 'Problema no coração (cardiopatia)?', 'detail' => 'Qual?'],
                    ['name' => 'marcapasso', 'type' => 'yesno', 'label' => 'Usa marcapasso?'],
                    ['name' => 'gestante', 'type' => 'yesno', 'label' => 'Está grávida (gestante)?'],
                ],
            ],
            [
                'key' => 'saude2',
                'title' => 'Saúde (parte 2)',
                'intro' => 'Toque em Sim ou Não.',
                'fields' => [
                    ['name' => 'alergias', 'type' => 'yesno', 'label' => 'Tem alergia?', 'detail' => 'A quê? (remédio, látex, iodo...)'],
                    ['name' => 'medicamentos', 'type' => 'yesno', 'label' => 'Toma algum remédio?', 'detail' => 'Quais?'],
                    ['name' => 'anticoagulante', 'type' => 'yesno', 'label' => 'Toma remédio para afinar o sangue (anticoagulante)?'],
                    ['name' => 'cirurgias', 'type' => 'yesno', 'label' => 'Já fez cirurgia?', 'detail' => 'Qual? Quando?'],
                    ['name' => 'fumante', 'type' => 'yesno', 'label' => 'Fuma?'],
                    ['name' => 'doencas_contagiosas', 'type' => 'yesno', 'label' => 'Doença contagiosa (hepatite, HIV...)?', 'detail' => 'Qual?'],
                    ['name' => 'cicatrizacao', 'type' => 'yesno', 'label' => 'Demora para cicatrizar?'],
                ],
            ],
            [
                'key' => 'habitos',
                'title' => 'Hábitos',
                'intro' => 'Como é o dia a dia do cliente.',
                'fields' => [
                    ['name' => 'calcados', 'type' => 'multi', 'label' => 'Calçados que mais usa', 'options' => ['Tênis', 'Sapato fechado', 'Salto alto', 'Sandália / chinelo', 'Sapatilha', 'Bota', 'Bico fino']],
                    ['name' => 'numero_calcado', 'type' => 'text', 'label' => 'Número do calçado', 'inputmode' => 'numeric', 'short' => true],
                    ['name' => 'atividade_fisica', 'type' => 'yesno', 'label' => 'Faz atividade física?', 'detail' => 'Qual?'],
                    ['name' => 'horas_em_pe', 'type' => 'choice', 'label' => 'Quanto tempo fica em pé por dia?', 'options' => ['Menos de 2 horas', '2 a 4 horas', '4 a 8 horas', 'Mais de 8 horas']],
                    ['name' => 'meias', 'type' => 'choice', 'label' => 'Usa meia?', 'options' => ['Sempre', 'Às vezes', 'Nunca']],
                ],
            ],
            [
                'key' => 'unhas',
                'title' => 'Avaliação das unhas',
                'intro' => 'Marque o pé onde aparece cada problema.',
                'fields' => [
                    ['name' => 'unhas', 'type' => 'sides', 'label' => 'Unhas', 'items' => [
                        'onicocriptose' => 'Onicocriptose (unha encravada)',
                        'onicomicose' => 'Onicomicose (micose de unha)',
                        'onicogrifose' => 'Onicogrifose (unha em garra)',
                        'onicolise' => 'Onicólise (unha descolando)',
                        'onicoatrofia' => 'Onicoatrofia (unha fina)',
                        'unha_involuta' => 'Unha em telha / involuta',
                        'onicofose' => 'Onicofose (calo na lateral da unha)',
                        'hematoma' => 'Hematoma (sangue pisado na unha)',
                    ]],
                ],
            ],
            [
                'key' => 'pele',
                'title' => 'Avaliação da pele',
                'intro' => 'Marque o pé onde aparece cada problema.',
                'fields' => [
                    ['name' => 'pele', 'type' => 'sides', 'label' => 'Pele', 'items' => [
                        'calos' => 'Calos (tiloma / heloma)',
                        'calosidades' => 'Calosidades',
                        'fissuras' => 'Fissuras (rachaduras)',
                        'hiperqueratose' => 'Hiperqueratose (pele grossa)',
                        'verrugas' => 'Verruga plantar',
                        'micose_interdigital' => 'Micose entre os dedos (frieira)',
                        'tinea' => 'Pé de atleta (tinea pedis)',
                        'anidrose' => 'Pele muito seca (anidrose)',
                    ]],
                    ['name' => 'bromidrose', 'type' => 'yesno', 'label' => 'Bromidrose (chulé forte)?'],
                    ['name' => 'hiperidrose', 'type' => 'yesno', 'label' => 'Hiperidrose (suor excessivo)?'],
                ],
            ],
            [
                'key' => 'sensibilidade',
                'title' => 'Sensibilidade e circulação',
                'intro' => 'Escolha para cada pé.',
                'fields' => [
                    ['name' => 'sens_tatil', 'type' => 'sidechoice', 'label' => 'Sensibilidade ao toque (monofilamento)', 'options' => ['Normal', 'Diminuída', 'Ausente']],
                    ['name' => 'sens_dolorosa', 'type' => 'sidechoice', 'label' => 'Sensibilidade à dor', 'options' => ['Normal', 'Diminuída', 'Ausente']],
                    ['name' => 'sens_termica', 'type' => 'sidechoice', 'label' => 'Sensibilidade ao quente / frio', 'options' => ['Normal', 'Diminuída', 'Ausente']],
                    ['name' => 'pulso', 'type' => 'sidechoice', 'label' => 'Pulso do pé (pedioso)', 'options' => ['Presente', 'Fraco', 'Ausente']],
                    ['name' => 'temperatura', 'type' => 'sidechoice', 'label' => 'Temperatura do pé', 'options' => ['Normal', 'Frio', 'Quente']],
                    ['name' => 'edema', 'type' => 'sides', 'label' => 'Inchaço', 'items' => ['edema' => 'Edema (pé inchado)', 'varizes' => 'Varizes']],
                ],
            ],
            [
                'key' => 'pisada',
                'title' => 'Pisada e deformidades',
                'intro' => 'Escolha para cada pé.',
                'fields' => [
                    ['name' => 'tipo_pisada', 'type' => 'sidechoice', 'label' => 'Tipo de pisada', 'options' => ['Neutra', 'Pronada (para dentro)', 'Supinada (para fora)']],
                    ['name' => 'tipo_pe', 'type' => 'sidechoice', 'label' => 'Tipo de pé', 'options' => ['Normal', 'Plano (chato)', 'Cavo (arco alto)']],
                    ['name' => 'deformidades', 'type' => 'sides', 'label' => 'Deformidades', 'items' => [
                        'hallux_valgus' => 'Hallux valgus (joanete)',
                        'joanete_alfaiate' => 'Joanete de alfaiate (dedinho)',
                        'dedos_garra' => 'Dedos em garra',
                        'dedos_martelo' => 'Dedos em martelo',
                        'esporao' => 'Esporão / dor no calcanhar',
                        'amputacao' => 'Amputação',
                    ]],
                ],
            ],
            [
                'key' => 'observacoes',
                'title' => 'Observações finais',
                'intro' => 'Anote o que for importante.',
                'fields' => [
                    ['name' => 'observacoes', 'type' => 'textarea', 'label' => 'Observações', 'placeholder' => 'Outras informações importantes'],
                    ['name' => 'plano_tratamento', 'type' => 'textarea', 'label' => 'Plano de tratamento', 'placeholder' => 'Ex.: podoprofilaxia + órtese na unha do hálux direito'],
                    ['name' => 'retorno', 'type' => 'choice', 'label' => 'Retorno', 'options' => ['7 dias', '15 dias', '30 dias', 'Quando precisar']],
                ],
            ],
        ];
    }

    public static function count(): int
    {
        return count(self::steps());
    }

    /**
     * @return array<string, mixed>|null
     */
    public static function step(int $number): ?array
    {
        return self::steps()[$number - 1] ?? null;
    }

    /**
     * Converte e limpa os dados enviados por uma etapa do formulário,
     * aceitando somente os campos e opções do modelo.
     *
     * @param array<string, mixed> $step
     * @param array<string, mixed> $data
     * @return array<string, mixed>
     */
    public static function sanitize(array $step, array $data): array
    {
        $out = [];
        foreach ($step['fields'] as $field) {
            $name = $field['name'];
            $value = $data[$name] ?? null;
            switch ($field['type']) {
                case 'yesno':
                    $out[$name] = in_array($value, ['sim', 'nao'], true) ? $value : null;
                    if (!empty($field['detail'])) {
                        $detail = trim((string)($data[$name . '_detalhe'] ?? ''));
                        $out[$name . '_detalhe'] = $out[$name] === 'sim' ? mb_substr($detail, 0, 500) : '';
                    }
                    break;
                case 'choice':
                    $out[$name] = in_array($value, $field['options'], true) ? $value : null;
                    break;
                case 'multi':
                    $value = is_array($value) ? $value : [];
                    $out[$name] = array_values(array_intersect($field['options'], $value));
                    break;
                case 'sides':
                    $value = is_array($value) ? $value : [];
                    $clean = [];
                    foreach (array_keys($field['items']) as $item) {
                        $sides = isset($value[$item]) && is_array($value[$item]) ? $value[$item] : [];
                        $sides = array_values(array_intersect(array_keys(self::SIDES), $sides));
                        if ($sides) {
                            $clean[$item] = $sides;
                        }
                    }
                    $out[$name] = $clean;
                    break;
                case 'sidechoice':
                    $value = is_array($value) ? $value : [];
                    $out[$name] = [];
                    foreach (array_keys(self::SIDES) as $side) {
                        $v = $value[$side] ?? null;
                        $out[$name][$side] = in_array($v, $field['options'], true) ? $v : null;
                    }
                    break;
                case 'text':
                    $out[$name] = mb_substr(trim((string)$value), 0, 255);
                    break;
                case 'textarea':
                    $out[$name] = mb_substr(trim((string)$value), 0, 5000);
                    break;
            }
        }

        return $out;
    }

    /**
     * Lista de alertas de saúde (para destacar na tela).
     *
     * @param array<string, mixed> $answers
     * @return array<int, string>
     */
    public static function alerts(array $answers): array
    {
        $alerts = [];
        foreach (self::ALERTS as $name => $label) {
            if (($answers[$name] ?? null) === 'sim') {
                $detail = trim((string)($answers[$name . '_detalhe'] ?? ''));
                $alerts[] = $detail !== '' ? $label . ': ' . $detail : $label;
            }
        }

        return $alerts;
    }

    /**
     * Resumo legível das respostas, agrupado por etapa.
     *
     * @param array<string, mixed> $answers
     * @return array<int, array{title: string, rows: array<int, array{label: string, value: string, positive: bool}>}>
     */
    public static function summary(array $answers): array
    {
        $result = [];
        foreach (self::steps() as $step) {
            $rows = [];
            foreach ($step['fields'] as $field) {
                $name = $field['name'];
                $v = $answers[$name] ?? null;
                switch ($field['type']) {
                    case 'yesno':
                        if ($v === null) {
                            $rows[] = ['label' => $field['label'], 'value' => '—', 'positive' => false];
                            break;
                        }
                        $text = $v === 'sim' ? 'Sim' : 'Não';
                        $detail = trim((string)($answers[$name . '_detalhe'] ?? ''));
                        if ($v === 'sim' && $detail !== '') {
                            $text .= ' — ' . $detail;
                        }
                        $rows[] = ['label' => $field['label'], 'value' => $text, 'positive' => $v === 'sim'];
                        break;
                    case 'choice':
                    case 'text':
                    case 'textarea':
                        $rows[] = ['label' => $field['label'], 'value' => ($v === null || $v === '') ? '—' : (string)$v, 'positive' => false];
                        break;
                    case 'multi':
                        $rows[] = ['label' => $field['label'], 'value' => $v ? implode(', ', (array)$v) : '—', 'positive' => false];
                        break;
                    case 'sides':
                        $any = false;
                        foreach ($field['items'] as $key => $label) {
                            $sides = (array)(($v ?? [])[$key] ?? []);
                            if ($sides) {
                                $any = true;
                                $rows[] = [
                                    'label' => $label,
                                    'value' => self::sidesText($sides),
                                    'positive' => true,
                                ];
                            }
                        }
                        if (!$any) {
                            $rows[] = ['label' => $field['label'], 'value' => 'Nada encontrado', 'positive' => false];
                        }
                        break;
                    case 'sidechoice':
                        $e = ($v ?? [])['E'] ?? null;
                        $d = ($v ?? [])['D'] ?? null;
                        $rows[] = [
                            'label' => $field['label'],
                            'value' => 'Esq.: ' . ($e ?? '—') . ' · Dir.: ' . ($d ?? '—'),
                            'positive' => false,
                        ];
                        break;
                }
            }
            $result[] = ['title' => $step['title'], 'rows' => $rows];
        }

        return $result;
    }

    /**
     * @param array<int, string> $sides
     */
    public static function sidesText(array $sides): string
    {
        sort($sides);
        if ($sides === ['D', 'E']) {
            return 'Os dois pés';
        }

        return $sides === ['E'] ? 'Pé esquerdo' : 'Pé direito';
    }
}
