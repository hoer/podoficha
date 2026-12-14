<?php
/**
 * Ficha de anamnese para impressão / PDF.
 *
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Anamnesis $anamnesis
 * @var array $summary
 * @var array<int, string> $alerts
 * @var \App\Model\Entity\Consent|null $consent
 * @var \App\Model\Entity\User $currentUser
 */
$client = $anamnesis->client;
$this->assign('title', 'Ficha - ' . $client->name);
?>
<header class="mb-4 flex items-start justify-between border-b-2 border-brand-700 pb-3">
    <div>
        <h1 class="text-[18pt] font-extrabold text-brand-800">Ficha de Anamnese — Podologia</h1>
        <p class="text-[10pt] text-slate-600"><?= h($currentUser->tenant?->name) ?><?= $currentUser->tenant?->phone ? ' · ' . h($currentUser->tenant->phone) : '' ?></p>
    </div>
    <div class="text-right text-[10pt] text-slate-600">
        <p>Data da ficha: <strong><?= $this->Fmt->date($anamnesis->created) ?></strong></p>
        <p>Profissional: <?= h($anamnesis->user?->name ?? $currentUser->name) ?></p>
    </div>
</header>

<section class="print-break mb-3 grid grid-cols-2 gap-x-6 gap-y-1 rounded-lg border border-slate-300 p-3 text-[10pt]">
    <p><span class="text-slate-500">Cliente:</span> <strong><?= h($client->name) ?></strong></p>
    <p><span class="text-slate-500">Nascimento:</span> <?= $client->birth_date ? $this->Fmt->date($client->birth_date) . ' (' . $client->age . ' anos)' : '—' ?></p>
    <p><span class="text-slate-500">Telefone:</span> <?= h($this->Fmt->phone($client->phone)) ?: '—' ?></p>
    <p><span class="text-slate-500">CPF:</span> <?= h($client->cpf) ?: '—' ?></p>
    <p class="col-span-2"><span class="text-slate-500">Endereço:</span> <?= h($client->address_display) ?: '—' ?></p>
</section>

<?php if ($alerts) : ?>
    <p class="print-break mb-3 rounded-lg border-2 border-amber-400 bg-amber-50 p-2 text-[10pt]"><strong>ATENÇÃO:</strong> <?= h(implode(' · ', $alerts)) ?></p>
<?php endif; ?>

<?= $this->element('anamnesis/summary', ['summary' => $summary, 'compact' => true]) ?>

<footer class="print-break mt-6 grid grid-cols-2 gap-8 text-[10pt]">
    <div class="text-center">
        <?php if ($consent) : ?>
            <img src="<?= $this->Url->build('/anamnese/termos/' . $consent->id . '/assinatura') ?>" alt="Assinatura" class="mx-auto h-16 object-contain">
        <?php else : ?>
            <div class="h-16"></div>
        <?php endif; ?>
        <div class="border-t border-slate-500 pt-1">Assinatura do cliente<?= $consent ? ' — termo LGPD assinado em ' . $this->Fmt->dateTime($consent->signed_at) : '' ?></div>
    </div>
    <div class="text-center">
        <div class="h-16"></div>
        <div class="border-t border-slate-500 pt-1">Assinatura do(a) podólogo(a)</div>
    </div>
</footer>
<p class="mt-4 text-center text-[8pt] text-slate-400">Documento com dados de saúde protegidos pela LGPD (Lei 13.709/2018). Gerado pelo Podoficha em <?= $this->Fmt->dateTime(\Cake\I18n\DateTime::now()) ?>.</p>
