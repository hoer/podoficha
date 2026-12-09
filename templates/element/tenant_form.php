<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Tenant $tenant
 */
?>
<?= $this->Form->create($tenant, ['novalidate' => true]) ?>
<div class="card max-w-2xl">
    <?= $this->Form->control('name', ['label' => 'Nome do consultório', 'placeholder' => 'Ex.: Podologia Pés Saudáveis']) ?>
    <?= $this->Form->control('slug', ['label' => 'Identificador (opcional)', 'help' => 'Letras minúsculas, números e hífen. Deixe vazio para gerar do nome.', 'required' => false]) ?>
    <?= $this->Form->control('email', ['label' => 'E-mail', 'type' => 'email', 'required' => false]) ?>
    <?= $this->Form->control('phone', ['label' => 'Telefone', 'type' => 'tel', 'data-mask' => 'phone', 'required' => false]) ?>
    <?= $this->Form->control('document', ['label' => 'CPF/CNPJ (opcional)', 'required' => false]) ?>
    <div class="mt-2 flex gap-3">
        <button type="submit" class="btn-primary">Salvar</button>
        <a href="<?= $this->Url->build($tenant->isNew() ? '/dashboard/consultorios' : '/dashboard/consultorios/' . $tenant->id) ?>" class="btn-ghost">Cancelar</a>
    </div>
</div>
<?= $this->Form->end() ?>
