<?php
/**
 * Uma etapa da ficha de anamnese.
 *
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Anamnesis $anamnesis
 * @var array<string, mixed> $step
 * @var array<int, array<string, mixed>> $steps
 * @var int $number
 * @var int $total
 */
$this->assign('title', $step['title'] . ' · Ficha');
// Tela de foco: esconde o menu de baixo no celular
$this->assign('focusMode', '1');
$answers = $anamnesis->answers ?? [];
$isLast = $number >= $total;
?>
<div class="mb-4 flex items-center justify-between gap-3">
    <a href="<?= $this->Url->build('/anamnese/clientes/' . $anamnesis->client_id) ?>" class="inline-flex min-w-0 items-center gap-1 text-lg font-semibold text-brand-700">
        <?= $this->element('icon', ['name' => 'back']) ?><span class="truncate"><?= h($anamnesis->client->name) ?></span>
    </a>
    <span class="shrink-0 text-lg font-semibold text-slate-500">Etapa <?= $number ?> de <?= $total ?></span>
</div>

<!-- Barra de progresso -->
<div class="mb-5 flex gap-1.5" aria-hidden="true">
    <?php for ($i = 1; $i <= $total; $i++) : ?>
        <a href="<?= $this->Url->build('/anamnese/fichas/' . $anamnesis->id . '/etapa/' . $i) ?>" title="<?= h($steps[$i - 1]['title']) ?>"
           class="h-3 flex-1 rounded-full <?= $i < $number ? 'bg-brand-400' : ($i === $number ? 'bg-brand-600' : 'bg-slate-200') ?>"></a>
    <?php endfor; ?>
</div>

<h1 class="text-3xl font-bold"><?= h($step['title']) ?></h1>
<?php if (!empty($step['intro'])) : ?><p class="mt-1 text-lg text-slate-600"><?= h($step['intro']) ?></p><?php endif; ?>

<?= $this->Form->create(null, ['url' => '/anamnese/fichas/' . $anamnesis->id . '/etapa/' . $number, 'class' => 'mt-5']) ?>
    <?php /* Enter no teclado = avançar */ ?>
    <button type="submit" name="go" value="<?= $isLast ? 'finish' : 'next' ?>" class="sr-only" tabindex="-1" aria-hidden="true">Próximo</button>
    <div class="grid gap-4">
        <?php foreach ($step['fields'] as $field) : ?>
            <?= $this->element('anamnesis/field', ['field' => $field, 'answers' => $answers]) ?>
        <?php endforeach; ?>
    </div>

    <div class="no-print sticky bottom-2 z-20 mt-8 grid grid-cols-[auto_1fr] gap-3 rounded-3xl bg-slate-50/90 py-2 backdrop-blur md:bottom-4">
        <?php if ($number > 1) : ?>
            <button type="submit" name="go" value="back" class="btn-secondary btn-xl"><?= $this->element('icon', ['name' => 'back', 'class' => 'w-7 h-7']) ?><span class="hidden sm:inline">Voltar</span></button>
        <?php else : ?>
            <span></span>
        <?php endif; ?>
        <?php if ($isLast) : ?>
            <button type="submit" name="go" value="finish" class="btn-primary btn-xl"><?= $this->element('icon', ['name' => 'check', 'class' => 'w-7 h-7']) ?> Concluir ficha</button>
        <?php else : ?>
            <button type="submit" name="go" value="next" class="btn-primary btn-xl">Próximo <?= $this->element('icon', ['name' => 'next', 'class' => 'w-7 h-7']) ?></button>
        <?php endif; ?>
    </div>
    <div class="mt-2 text-center">
        <button type="submit" name="go" value="save" class="text-lg font-semibold text-slate-600 underline underline-offset-4">Salvar e sair</button>
    </div>
<?= $this->Form->end() ?>
