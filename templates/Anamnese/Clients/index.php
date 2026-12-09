<?php
/**
 * Lista / busca de clientes.
 *
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\Client> $clients
 * @var string $q
 */
$this->assign('title', 'Clientes');
?>
<div class="mb-5 flex items-center justify-between gap-3">
    <h1 class="text-3xl font-bold">Clientes</h1>
    <a href="<?= $this->Url->build('/anamnese/clientes/novo') ?>" class="btn-primary">
        <?= $this->element('icon', ['name' => 'plus']) ?> Novo
    </a>
</div>
<?= $this->element('search_box', ['q' => $q]) ?>

<?php if ($q !== '') : ?>
    <p class="mt-4 text-lg text-slate-600">
        Resultado para “<strong><?= h($q) ?></strong>”:
        <a href="<?= $this->Url->build('/anamnese/clientes') ?>" class="ml-2 font-semibold text-brand-700 underline">limpar busca</a>
    </p>
<?php endif; ?>

<div class="mt-5 grid gap-3 md:grid-cols-2">
    <?php foreach ($clients as $client) : ?>
        <?= $this->element('client_row', ['client' => $client]) ?>
    <?php endforeach; ?>
</div>

<?php if ($clients->count() === 0) : ?>
    <div class="card mt-5 text-center">
        <p class="text-xl font-semibold">Nenhum cliente encontrado.</p>
        <a href="<?= $this->Url->build('/anamnese/clientes/novo') ?>" class="btn-primary mt-4">Cadastrar novo cliente</a>
    </div>
<?php endif; ?>

<?= $this->element('pager') ?>
