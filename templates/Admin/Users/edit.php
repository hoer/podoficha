<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\User $user
 */
$this->assign('title', 'Editar acesso');
?>
<h1 class="mb-1 text-3xl font-bold">Editar acesso</h1>
<p class="mb-5 text-slate-600"><?= $user->tenant ? 'Consultório: ' . h($user->tenant->name) : 'Super admin' ?></p>
<?= $this->Form->create($user, ['novalidate' => true]) ?>
<div class="card max-w-2xl">
    <?= $this->Form->control('name', ['label' => 'Nome']) ?>
    <?= $this->Form->control('email', ['label' => 'E-mail', 'type' => 'email']) ?>
    <div class="flex gap-3">
        <button type="submit" class="btn-primary">Salvar</button>
        <a href="<?= $this->Url->build($user->tenant_id ? '/dashboard/consultorios/' . $user->tenant_id : '/dashboard/usuarios') ?>" class="btn-ghost">Cancelar</a>
    </div>
</div>
<?= $this->Form->end() ?>
