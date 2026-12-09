<?php
/**
 * Termo de consentimento LGPD com assinatura na tela.
 *
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Client $client
 * @var \App\Model\Entity\Consent $consent
 * @var string $termText
 */
$this->assign('title', 'Termo de consentimento');
$this->assign('focusMode', '1');
?>
<a href="<?= $this->Url->build('/anamnese/clientes/' . $client->id) ?>" class="mb-3 inline-flex items-center gap-1 text-lg font-semibold text-brand-700"><?= $this->element('icon', ['name' => 'back']) ?> <?= h($client->name) ?></a>
<h1 class="mb-2 text-3xl font-bold">Termo de consentimento</h1>
<p class="mb-5 text-lg text-slate-600">Entregue o aparelho para o cliente ler e assinar.</p>

<?= $this->Form->create($consent, ['novalidate' => true]) ?>
<div class="card max-h-[50vh] overflow-y-auto whitespace-pre-line text-lg leading-relaxed text-slate-800" tabindex="0"><?= h($termText) ?></div>

<div class="card mt-5">
    <label class="flex items-start gap-3 text-xl font-semibold">
        <input type="checkbox" name="agree" value="1" class="mt-1 h-8 w-8 shrink-0 accent-brand-600" required>
        Li e concordo com o termo acima.
    </label>

    <div class="mt-6">
        <?= $this->Form->control('signer_name', ['label' => 'Nome de quem assina', 'help' => 'Se for o responsável, escreva o nome dele.']) ?>
    </div>

    <div data-signature="#signature-input">
        <div class="mb-2 flex items-center justify-between">
            <span class="field-label mb-0">Assinatura</span>
            <button type="button" class="btn-ghost btn-sm" data-signature-clear>Limpar</button>
        </div>
        <div class="relative">
            <canvas class="block h-56 w-full touch-none rounded-2xl border-4 border-dashed border-slate-300 bg-white md:h-64" aria-label="Quadro para assinar com o dedo"></canvas>
            <p class="pointer-events-none absolute inset-0 flex items-center justify-center text-xl text-slate-400" data-signature-hint>Assine aqui com o dedo</p>
            <div class="pointer-events-none absolute inset-x-8 bottom-10 border-b-2 border-slate-300"></div>
        </div>
        <input type="hidden" name="signature" id="signature-input">
    </div>
</div>

<div class="mt-6 grid gap-3 sm:grid-cols-2">
    <button type="submit" class="btn-primary btn-xl w-full"><?= $this->element('icon', ['name' => 'check', 'class' => 'w-7 h-7']) ?> Confirmar assinatura</button>
    <a href="<?= $this->Url->build('/anamnese/clientes/' . $client->id) ?>" class="btn-ghost btn-xl w-full">Cancelar</a>
</div>
<?= $this->Form->end() ?>
