<?php
/**
 * Minha conta.
 *
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\User $user
 */
$this->assign('title', 'Minha conta');
?>
<h1 class="mb-2 text-3xl font-bold">Minha conta</h1>
<p class="mb-5 text-lg text-slate-600"><?= h($user->name) ?> · <?= h($user->email) ?></p>

<?= $this->Form->create($user, ['novalidate' => true]) ?>
<div class="card">
    <h2 class="mb-4 text-xl font-bold">Trocar senha</h2>
    <?= $this->Form->control('current_password', ['label' => 'Senha atual', 'type' => 'password', 'value' => '', 'autocomplete' => 'current-password', 'required' => true]) ?>
    <?= $this->Form->control('password', ['label' => 'Nova senha', 'type' => 'password', 'value' => '', 'autocomplete' => 'new-password', 'help' => 'Pelo menos 8 caracteres.']) ?>
    <?= $this->Form->control('password_confirm', ['label' => 'Repita a nova senha', 'type' => 'password', 'value' => '', 'autocomplete' => 'new-password']) ?>
    <button type="submit" class="btn-primary btn-xl w-full">Salvar nova senha</button>
</div>
<?= $this->Form->end() ?>

<div class="mt-8">
    <?= $this->Form->postLink($this->element('icon', ['name' => 'logout']) . ' Sair do Podoficha', '/sair', ['escapeTitle' => false, 'class' => 'btn-secondary btn-xl w-full']) ?>
</div>
