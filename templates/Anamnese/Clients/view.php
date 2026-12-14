<?php
/**
 * Ficha do cliente: dados, alertas, ações rápidas, fichas, atendimentos, fotos e termos.
 *
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Client $client
 * @var \App\Model\Entity\Anamnesis|null $latest
 * @var array<int, string> $alerts
 */
$this->assign('title', $client->name);
$draft = null;
foreach ($client->anamneses as $a) {
    if ($a->status === 'rascunho') {
        $draft = $a;
        break;
    }
}
$consent = $client->consents[0] ?? null;
$base = '/anamnese/clientes/' . $client->id;
?>
<a href="<?= $this->Url->build('/anamnese') ?>" class="mb-3 inline-flex items-center gap-1 text-lg font-semibold text-brand-700"><?= $this->element('icon', ['name' => 'back']) ?> Início</a>

<div class="card">
    <div class="flex items-start gap-4">
        <span class="flex h-16 w-16 shrink-0 items-center justify-center rounded-full bg-brand-100 text-2xl font-bold text-brand-800"><?= h($client->initials) ?></span>
        <div class="min-w-0 flex-1">
            <h1 class="text-2xl font-bold leading-tight md:text-3xl"><?= h($client->name) ?></h1>
            <p class="mt-1 text-lg text-slate-600">
                <?php if ($client->age !== null) : ?><?= $client->age ?> anos (<?= $this->Fmt->date($client->birth_date) ?>)<?php else : ?>Data de nascimento não informada<?php endif; ?>
            </p>
            <?php if ($client->cpf) : ?><p class="text-base text-slate-500">CPF <?= h($client->cpf) ?></p><?php endif; ?>
            <?php if ($client->address) : ?>
                <p class="mt-1 flex items-start gap-1 text-base text-slate-500"><?= $this->element('icon', ['name' => 'pin', 'class' => 'mt-1 w-4 h-4 shrink-0']) ?><span><?= h($client->address_display) ?></span></p>
            <?php endif; ?>
        </div>
        <a href="<?= $this->Url->build($base . '/editar') ?>" class="btn-ghost btn-sm" aria-label="Editar dados"><?= $this->element('icon', ['name' => 'pen', 'class' => 'w-5 h-5']) ?><span class="hidden sm:inline">Editar</span></a>
    </div>

    <?php if ($client->phone) : ?>
        <div class="mt-4 flex flex-wrap gap-3">
            <a href="tel:<?= h(preg_replace('/\D+/', '', $client->phone)) ?>" class="btn-secondary btn-sm"><?= $this->element('icon', ['name' => 'phone', 'class' => 'w-5 h-5']) ?> <?= h($this->Fmt->phone($client->phone)) ?></a>
            <?php if ($client->whatsapp_url) : ?>
                <a href="<?= h($client->whatsapp_url) ?>" target="_blank" rel="noopener" class="btn-secondary btn-sm"><?= $this->element('icon', ['name' => 'whatsapp', 'class' => 'w-5 h-5']) ?> WhatsApp</a>
            <?php endif; ?>
        </div>
    <?php endif; ?>

    <?php if ($alerts) : ?>
        <div class="mt-4 rounded-2xl border-2 border-amber-300 bg-amber-50 p-4">
            <p class="flex items-center gap-2 text-lg font-bold text-amber-900"><?= $this->element('icon', ['name' => 'alert']) ?> Atenção</p>
            <div class="mt-2 flex flex-wrap gap-2">
                <?php foreach ($alerts as $alert) : ?><span class="alert-chip text-base"><?= h($alert) ?></span><?php endforeach; ?>
            </div>
        </div>
    <?php endif; ?>
    <?php if ($client->notes) : ?>
        <p class="mt-4 rounded-2xl bg-slate-50 p-4 text-lg text-slate-700"><?= nl2br(h($client->notes)) ?></p>
    <?php endif; ?>
</div>

<!-- Ações rápidas -->
<div class="mt-5 grid grid-cols-2 gap-3 md:grid-cols-4">
    <?php if ($draft) : ?>
        <a href="<?= $this->Url->build('/anamnese/fichas/' . $draft->id . '/etapa/1') ?>" class="btn-primary col-span-2 min-h-24 flex-col text-xl md:col-span-1">
            <?= $this->element('icon', ['name' => 'clipboard', 'class' => 'w-8 h-8']) ?> Continuar ficha
        </a>
    <?php else : ?>
        <?= $this->Form->postLink(
            $this->element('icon', ['name' => 'clipboard', 'class' => 'w-8 h-8']) . ' Nova ficha de anamnese',
            $base . '/nova-ficha',
            ['escapeTitle' => false, 'class' => 'btn-primary col-span-2 min-h-24 flex-col text-xl md:col-span-1 text-center'],
        ) ?>
    <?php endif; ?>
    <a href="<?= $this->Url->build($base . '/novo-atendimento') ?>" class="btn-secondary min-h-24 flex-col text-center">
        <?= $this->element('icon', ['name' => 'calendar', 'class' => 'w-8 h-8']) ?> Novo atendimento
    </a>
    <a href="<?= $this->Url->build($base . '/fotos/nova') ?>" class="btn-secondary min-h-24 flex-col text-center">
        <?= $this->element('icon', ['name' => 'camera', 'class' => 'w-8 h-8']) ?> Tirar foto
    </a>
    <a href="<?= $this->Url->build($base . '/termo') ?>" class="btn-secondary min-h-24 flex-col text-center <?= $consent ? '' : 'border-amber-300 bg-amber-50' ?> col-span-2 md:col-span-1">
        <?= $this->element('icon', ['name' => 'signature', 'class' => 'w-8 h-8']) ?>
        <?= $consent ? 'Termo assinado ✓' : 'Assinar termo LGPD' ?>
    </a>
</div>

<!-- Fichas de anamnese -->
<section class="mt-8" id="fichas">
    <h2 class="mb-3 text-xl font-bold">Fichas de anamnese</h2>
    <?php if (!$client->anamneses) : ?>
        <p class="card text-lg text-slate-600">Nenhuma ficha ainda. Toque em <strong>Nova ficha de anamnese</strong>.</p>
    <?php else : ?>
        <div class="grid gap-3">
            <?php foreach ($client->anamneses as $a) : ?>
                <a href="<?= $this->Url->build($a->status === 'rascunho' ? '/anamnese/fichas/' . $a->id . '/etapa/1' : '/anamnese/fichas/' . $a->id) ?>" class="flex items-center justify-between gap-3 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm hover:bg-brand-50">
                    <span>
                        <span class="block text-lg font-semibold">Ficha de <?= $this->Fmt->date($a->created) ?></span>
                        <span class="block text-base text-slate-500"><?= h(mb_strimwidth((string)$a->answer('queixa_principal', ''), 0, 80, '…')) ?: '—' ?></span>
                    </span>
                    <?php if ($a->status === 'rascunho') : ?>
                        <span class="badge bg-amber-100 text-amber-900">Em andamento</span>
                    <?php else : ?>
                        <span class="badge bg-emerald-100 text-emerald-900">Concluída</span>
                    <?php endif; ?>
                </a>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>

<!-- Atendimentos -->
<section class="mt-8" id="atendimentos">
    <div class="mb-3 flex items-center justify-between">
        <h2 class="text-xl font-bold">Atendimentos (evolução)</h2>
        <a href="<?= $this->Url->build($base . '/novo-atendimento') ?>" class="btn-ghost btn-sm"><?= $this->element('icon', ['name' => 'plus', 'class' => 'w-5 h-5']) ?> Novo</a>
    </div>
    <?php if (!$client->appointments) : ?>
        <p class="card text-lg text-slate-600">Nenhum atendimento registrado.</p>
    <?php else : ?>
        <ol class="relative ml-3 border-l-4 border-brand-100">
            <?php foreach ($client->appointments as $ap) : ?>
                <li class="mb-4 ml-5">
                    <span class="absolute -left-[11px] mt-5 h-5 w-5 rounded-full border-4 border-white bg-brand-500"></span>
                    <div class="card">
                        <div class="flex items-start justify-between gap-3">
                            <div>
                                <p class="text-base font-semibold text-brand-700"><?= $this->Fmt->relativeDay($ap->date) ?></p>
                                <p class="text-lg font-semibold"><?= h($ap->procedure_name) ?></p>
                            </div>
                            <a href="<?= $this->Url->build('/anamnese/atendimentos/' . $ap->id . '/editar') ?>" class="btn-ghost btn-sm" aria-label="Editar atendimento"><?= $this->element('icon', ['name' => 'pen', 'class' => 'w-5 h-5']) ?></a>
                        </div>
                        <?php if ($ap->notes) : ?><p class="mt-2 text-lg text-slate-700"><?= nl2br(h($ap->notes)) ?></p><?php endif; ?>
                        <?php if ($ap->photos) : ?>
                            <div class="mt-3 flex flex-wrap gap-2">
                                <?php foreach ($ap->photos as $p) : ?>
                                    <a href="<?= $this->Url->build('/anamnese/fotos/' . $p->id) ?>"><img src="<?= $this->Url->build('/anamnese/fotos/' . $p->id . '/arquivo') ?>" alt="Foto do atendimento" loading="lazy" class="h-20 w-20 rounded-xl object-cover"></a>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </li>
            <?php endforeach; ?>
        </ol>
    <?php endif; ?>
</section>

<!-- Fotos -->
<section class="mt-8" id="fotos">
    <div class="mb-3 flex items-center justify-between">
        <h2 class="text-xl font-bold">Fotos dos pés</h2>
        <a href="<?= $this->Url->build($base . '/fotos/nova') ?>" class="btn-ghost btn-sm"><?= $this->element('icon', ['name' => 'camera', 'class' => 'w-5 h-5']) ?> Nova</a>
    </div>
    <?php if (!$client->photos) : ?>
        <p class="card text-lg text-slate-600">Nenhuma foto ainda.</p>
    <?php else : ?>
        <div class="grid grid-cols-3 gap-2 sm:grid-cols-4 md:grid-cols-6">
            <?php foreach ($client->photos as $p) : ?>
                <a href="<?= $this->Url->build('/anamnese/fotos/' . $p->id) ?>" class="group relative block aspect-square overflow-hidden rounded-2xl bg-slate-200">
                    <img src="<?= $this->Url->build('/anamnese/fotos/' . $p->id . '/arquivo') ?>" alt="<?= h($p->caption ?: 'Foto do pé') ?>" loading="lazy" class="h-full w-full object-cover">
                    <span class="absolute inset-x-0 bottom-0 bg-black/50 px-2 py-1 text-xs font-semibold text-white"><?= $this->Fmt->date($p->created) ?></span>
                </a>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>

<!-- Termos -->
<section class="mt-8" id="termos">
    <h2 class="mb-3 text-xl font-bold">Termo de consentimento (LGPD)</h2>
    <?php if (!$client->consents) : ?>
        <div class="card flex flex-wrap items-center justify-between gap-3 border-amber-300 bg-amber-50">
            <p class="text-lg text-amber-900">O cliente ainda não assinou o termo.</p>
            <a href="<?= $this->Url->build($base . '/termo') ?>" class="btn-primary">Assinar agora</a>
        </div>
    <?php else : ?>
        <div class="grid gap-3">
            <?php foreach ($client->consents as $c) : ?>
                <a href="<?= $this->Url->build('/anamnese/termos/' . $c->id) ?>" class="flex items-center justify-between rounded-2xl border border-slate-200 bg-white p-4 shadow-sm hover:bg-brand-50">
                    <span>
                        <span class="block text-lg font-semibold">Assinado por <?= h($c->signer_name) ?></span>
                        <span class="block text-base text-slate-500"><?= $this->Fmt->dateTime($c->signed_at) ?></span>
                    </span>
                    <span class="badge bg-emerald-100 text-emerald-900">Assinado</span>
                </a>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>
