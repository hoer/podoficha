<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Tenant $tenant
 * @var array<string, int> $stats
 */
$this->assign('title', $tenant->name);
?>
<a href="<?= $this->Url->build('/dashboard/consultorios') ?>" class="mb-3 inline-flex items-center gap-1 font-semibold text-brand-700"><?= $this->element('icon', ['name' => 'back', 'class' => 'w-5 h-5']) ?> Consultórios</a>
<div class="flex flex-wrap items-start justify-between gap-3">
    <div>
        <h1 class="text-3xl font-bold"><?= h($tenant->name) ?></h1>
        <p class="text-slate-600"><?= h($tenant->email) ?> <?= $tenant->phone ? '· ' . h($tenant->phone) : '' ?> <?= $tenant->document ? '· ' . h($tenant->document) : '' ?></p>
        <p class="mt-1"><?= $tenant->active ? '<span class="badge bg-emerald-100 text-emerald-900">Ativo</span>' : '<span class="badge bg-slate-200 text-slate-700">Inativo</span>' ?></p>
    </div>
    <div class="flex flex-wrap gap-2">
        <a href="<?= $this->Url->build('/dashboard/consultorios/' . $tenant->id . '/editar') ?>" class="btn-secondary btn-sm"><?= $this->element('icon', ['name' => 'pen', 'class' => 'w-5 h-5']) ?> Editar</a>
        <?= $this->Form->postLink(
            $this->element('icon', ['name' => 'power', 'class' => 'w-5 h-5']) . ($tenant->active ? ' Desativar' : ' Ativar'),
            '/dashboard/consultorios/' . $tenant->id . '/ativar',
            ['escapeTitle' => false, 'class' => $tenant->active ? 'btn-danger btn-sm' : 'btn-primary btn-sm', 'confirm' => $tenant->active ? 'Desativar o consultório? Ninguém dele vai conseguir entrar.' : 'Ativar o consultório?'],
        ) ?>
    </div>
</div>

<div class="mt-6 grid grid-cols-3 gap-4">
    <div class="card"><p class="text-sm font-semibold text-slate-500">Clientes</p><p class="text-3xl font-extrabold"><?= $stats['clients'] ?></p></div>
    <div class="card"><p class="text-sm font-semibold text-slate-500">Fichas</p><p class="text-3xl font-extrabold"><?= $stats['anamneses'] ?></p></div>
    <div class="card"><p class="text-sm font-semibold text-slate-500">Atendimentos</p><p class="text-3xl font-extrabold"><?= $stats['appointments'] ?></p></div>
</div>

<section class="mt-8">
    <div class="mb-3 flex items-center justify-between">
        <h2 class="text-xl font-bold">Acessos (podólogas)</h2>
        <a href="<?= $this->Url->build('/dashboard/usuarios/novo/' . $tenant->id) ?>" class="btn-primary btn-sm"><?= $this->element('icon', ['name' => 'plus', 'class' => 'w-5 h-5']) ?> Criar acesso</a>
    </div>
    <?php if (!$tenant->users) : ?>
        <p class="card text-slate-600">Nenhum acesso criado ainda.</p>
    <?php else : ?>
        <?= $this->element('users_table', ['users' => $tenant->users, 'showTenant' => false]) ?>
    <?php endif; ?>
</section>
