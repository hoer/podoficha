<?php
/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\User> $users
 * @var string $q
 */
$this->assign('title', 'Usuários');
?>
<div class="mb-5 flex flex-wrap items-center justify-between gap-3">
    <h1 class="text-3xl font-bold">Usuários</h1>
    <a href="<?= $this->Url->build('/dashboard/usuarios/novo') ?>" class="btn-primary"><?= $this->element('icon', ['name' => 'plus']) ?> Novo usuário</a>
</div>
<form method="get" class="mb-5 flex gap-2">
    <input type="search" name="q" value="<?= h($q) ?>" placeholder="Buscar por nome ou e-mail" class="input">
    <button class="btn-secondary">Buscar</button>
</form>
<?= $this->element('users_table', ['users' => $users, 'showTenant' => true]) ?>
<?= $this->element('pager') ?>
