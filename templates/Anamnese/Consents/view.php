<?php
/**
 * Termo assinado.
 *
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Consent $consent
 */
$this->assign('title', 'Termo assinado');
?>
<a href="<?= $this->Url->build('/anamnese/clientes/' . $consent->client_id) ?>" class="no-print mb-3 inline-flex items-center gap-1 text-lg font-semibold text-brand-700"><?= $this->element('icon', ['name' => 'back']) ?> <?= h($consent->client->name) ?></a>
<div class="card">
    <div class="whitespace-pre-line text-lg leading-relaxed"><?= h($consent->term_text) ?></div>
    <div class="mt-6 border-t-2 border-slate-200 pt-4 text-center">
        <img src="<?= $this->Url->build('/anamnese/termos/' . $consent->id . '/assinatura') ?>" alt="Assinatura de <?= h($consent->signer_name) ?>" class="mx-auto max-h-40">
        <p class="mt-2 text-lg font-semibold"><?= h($consent->signer_name) ?></p>
        <p class="text-base text-slate-600">Assinado em <?= $this->Fmt->dateTime($consent->signed_at) ?></p>
        <p class="mt-2 break-all text-xs text-slate-400">Código de verificação: <?= h($consent->signature_hash) ?></p>
    </div>
</div>
<div class="no-print mt-6 text-center">
    <button type="button" onclick="window.print()" class="btn-secondary"><?= $this->element('icon', ['name' => 'print']) ?> Imprimir termo</button>
</div>
