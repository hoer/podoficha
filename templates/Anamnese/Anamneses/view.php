<?php
/**
 * Ficha de anamnese (leitura).
 *
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Anamnesis $anamnesis
 * @var array $summary
 * @var array<int, string> $alerts
 */
$this->assign('title', 'Ficha de ' . $anamnesis->client->name);
?>
<a href="<?= $this->Url->build('/anamnese/clientes/' . $anamnesis->client_id) ?>" class="mb-3 inline-flex items-center gap-1 text-lg font-semibold text-brand-700"><?= $this->element('icon', ['name' => 'back']) ?> <?= h($anamnesis->client->name) ?></a>

<div class="flex flex-wrap items-start justify-between gap-3">
    <div>
        <h1 class="text-3xl font-bold">Ficha de anamnese</h1>
        <p class="mt-1 text-lg text-slate-600">
            <?= $this->Fmt->longDate($anamnesis->created) ?>
            <?php if ($anamnesis->status === 'rascunho') : ?>
                · <span class="badge bg-amber-100 text-amber-900">Em andamento</span>
            <?php else : ?>
                · <span class="badge bg-emerald-100 text-emerald-900">Concluída</span>
            <?php endif; ?>
        </p>
    </div>
</div>

<div class="mt-5 grid grid-cols-2 gap-3 md:grid-cols-4">
    <a href="<?= $this->Url->build('/anamnese/fichas/' . $anamnesis->id . '/etapa/1') ?>" class="btn-secondary min-h-20 flex-col"><?= $this->element('icon', ['name' => 'pen', 'class' => 'w-7 h-7']) ?> <?= $anamnesis->status === 'rascunho' ? 'Continuar' : 'Editar' ?></a>
    <a href="<?= $this->Url->build('/anamnese/fichas/' . $anamnesis->id . '/imprimir') ?>" class="btn-secondary min-h-20 flex-col"><?= $this->element('icon', ['name' => 'print', 'class' => 'w-7 h-7']) ?> Imprimir / PDF</a>
    <a href="<?= $this->Url->build('/anamnese/clientes/' . $anamnesis->client_id . '/fotos/nova?ficha=' . $anamnesis->id) ?>" class="btn-secondary min-h-20 flex-col"><?= $this->element('icon', ['name' => 'camera', 'class' => 'w-7 h-7']) ?> Foto dos pés</a>
    <a href="<?= $this->Url->build('/anamnese/clientes/' . $anamnesis->client_id . '/termo') ?>" class="btn-secondary min-h-20 flex-col"><?= $this->element('icon', ['name' => 'signature', 'class' => 'w-7 h-7']) ?> Termo LGPD</a>
</div>

<?php if ($alerts) : ?>
    <div class="mt-5 rounded-2xl border-2 border-amber-300 bg-amber-50 p-4">
        <p class="flex items-center gap-2 text-lg font-bold text-amber-900"><?= $this->element('icon', ['name' => 'alert']) ?> Atenção</p>
        <div class="mt-2 flex flex-wrap gap-2"><?php foreach ($alerts as $al) : ?><span class="alert-chip text-base"><?= h($al) ?></span><?php endforeach; ?></div>
    </div>
<?php endif; ?>

<div class="mt-5">
    <?= $this->element('anamnesis/summary', ['summary' => $summary]) ?>
</div>

<?php if ($anamnesis->photos) : ?>
    <section class="mt-6">
        <h2 class="mb-3 text-xl font-bold">Fotos desta ficha</h2>
        <div class="grid grid-cols-3 gap-2 md:grid-cols-6">
            <?php foreach ($anamnesis->photos as $p) : ?>
                <a href="<?= $this->Url->build('/anamnese/fotos/' . $p->id) ?>" class="block aspect-square overflow-hidden rounded-2xl bg-slate-200"><img src="<?= $this->Url->build('/anamnese/fotos/' . $p->id . '/arquivo') ?>" alt="Foto" class="h-full w-full object-cover" loading="lazy"></a>
            <?php endforeach; ?>
        </div>
    </section>
<?php endif; ?>

<div class="mt-10 text-center">
    <?= $this->Form->postLink('Apagar esta ficha', '/anamnese/fichas/' . $anamnesis->id . '/apagar', [
        'class' => 'text-base font-semibold text-red-700 underline',
        'confirm' => 'Apagar esta ficha de anamnese? Não dá para desfazer.',
    ]) ?>
</div>
