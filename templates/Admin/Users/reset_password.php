<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\User $user
 * @var string $suggestedPassword
 */
$this->assign('title', 'Redefinir senha');
?>
<h1 class="mb-1 text-3xl font-bold">Redefinir senha</h1>
<p class="mb-5 text-slate-600"><?= h($user->name) ?> · <?= h($user->email) ?></p>
<?= $this->Form->create($user, ['novalidate' => true]) ?>
<div class="card max-w-2xl">
    <?= $this->Form->control('password', ['label' => 'Nova senha', 'type' => 'text', 'value' => $suggestedPassword, 'help' => 'Pelo menos 8 caracteres. Anote e passe para a pessoa.', 'autocomplete' => 'off']) ?>
    <div class="flex gap-3">
        <button type="submit" class="btn-primary">Salvar nova senha</button>
        <a href="<?= $this->Url->build($user->tenant_id ? '/dashboard/consultorios/' . $user->tenant_id : '/dashboard/usuarios') ?>" class="btn-ghost">Cancelar</a>
    </div>
</div>
<?= $this->Form->end() ?>
