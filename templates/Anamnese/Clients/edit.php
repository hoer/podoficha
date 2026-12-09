<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Client $client
 */
$this->assign('title', 'Editar cliente');
?>
<a href="<?= $this->Url->build('/anamnese/clientes/' . $client->id) ?>" class="mb-3 inline-flex items-center gap-1 text-lg font-semibold text-brand-700"><?= $this->element('icon', ['name' => 'back']) ?> Voltar</a>
<h1 class="mb-5 text-3xl font-bold">Editar cliente</h1>
<?= $this->element('client_form', ['client' => $client]) ?>

<div class="mt-10 rounded-2xl border-2 border-red-200 bg-red-50 p-5">
    <h2 class="text-lg font-bold text-red-800">Apagar cliente</h2>
    <p class="mt-1 text-base text-red-800">Apaga também as fichas, fotos, atendimentos e termos deste cliente. Não dá para desfazer.</p>
    <?= $this->Form->postLink('Apagar cliente', '/anamnese/clientes/' . $client->id . '/apagar', [
        'class' => 'btn-danger mt-4',
        'confirm' => 'Tem certeza que quer apagar ' . $client->name . ' e todos os dados dele(a)?',
    ]) ?>
</div>
