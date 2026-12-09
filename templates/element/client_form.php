<?php
/**
 * Formulário de cliente (usado no cadastro e na edição).
 *
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Client $client
 */
$hasExtra = $client->cpf || $client->address || $client->notes || $client->getError('cpf') || $client->getError('address');
?>
<?= $this->Form->create($client, ['novalidate' => true]) ?>
<div class="card">
    <?= $this->Form->control('name', ['label' => 'Nome completo', 'autocomplete' => 'off', 'autocapitalize' => 'words', 'placeholder' => 'Ex.: Maria da Silva']) ?>
    <?= $this->Form->control('phone', ['label' => 'Telefone / WhatsApp', 'type' => 'tel', 'inputmode' => 'tel', 'data-mask' => 'phone', 'placeholder' => '(11) 98888-7777', 'required' => false]) ?>
    <?= $this->Form->control('birth_date', ['label' => 'Data de nascimento', 'type' => 'date', 'max' => date('Y-m-d'), 'required' => false]) ?>

    <details class="group rounded-2xl border-2 border-dashed border-slate-300 p-4" <?= $hasExtra ? 'open' : '' ?>>
        <summary class="cursor-pointer list-none text-lg font-semibold text-brand-700">
            <span class="group-open:hidden">+ Mais informações (opcional)</span>
            <span class="hidden group-open:inline">− Mais informações (opcional)</span>
        </summary>
        <div class="mt-4">
            <?= $this->Form->control('cpf', ['label' => 'CPF', 'inputmode' => 'numeric', 'data-mask' => 'cpf', 'placeholder' => '000.000.000-00', 'required' => false]) ?>
            <?= $this->Form->control('address', ['label' => 'Endereço', 'placeholder' => 'Rua, número, bairro, cidade', 'required' => false]) ?>
            <?= $this->Form->control('notes', ['label' => 'Anotações', 'type' => 'textarea', 'rows' => 3, 'placeholder' => 'Algo importante sobre o cliente', 'required' => false]) ?>
        </div>
    </details>
</div>
<div class="mt-6 grid gap-3 sm:grid-cols-2">
    <button type="submit" class="btn-primary btn-xl w-full"><?= $this->element('icon', ['name' => 'check', 'class' => 'w-7 h-7']) ?> Salvar</button>
    <a href="<?= $this->Url->build($client->isNew() ? '/anamnese' : '/anamnese/clientes/' . $client->id) ?>" class="btn-ghost btn-xl w-full">Cancelar</a>
</div>
<?= $this->Form->end() ?>
