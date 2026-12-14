<?php
/**
 * Linha de cliente (lista).
 *
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Client $client
 */
?>
<a href="<?= $this->Url->build('/anamnese/clientes/' . $client->id) ?>" class="flex items-center gap-4 rounded-2xl bg-white p-4 border border-slate-200 shadow-sm hover:border-brand-300 hover:bg-brand-50 active:bg-brand-100">
    <span class="flex h-14 w-14 shrink-0 items-center justify-center rounded-full bg-brand-100 text-xl font-bold text-brand-800"><?= h($client->initials) ?></span>
    <span class="min-w-0 flex-1">
        <span class="block text-xl font-semibold leading-snug text-slate-900"><?= h($client->name) ?></span>
        <span class="block text-base text-slate-500">
            <?= $client->phone ? h($this->Fmt->phone($client->phone)) : 'Sem telefone' ?>
            <?php if ($client->age !== null) : ?> · <?= $client->age ?> anos<?php endif; ?>
        </span>
        <?php if ($client->address) : ?>
            <span class="mt-0.5 flex items-start gap-1 text-base text-slate-500"><?= $this->element('icon', ['name' => 'pin', 'class' => 'mt-1 w-4 h-4 shrink-0']) ?><span class="line-clamp-2"><?= h($client->address_display) ?></span></span>
        <?php endif; ?>
    </span>
    <?= $this->element('icon', ['name' => 'next', 'class' => 'w-7 h-7 text-slate-400']) ?>
</a>
