<?php
/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\Tenant> $tenants
 * @var string $q
 * @var array<int, int> $clientCounts
 */
$this->assign('title', 'Consultórios');
?>
<div class="mb-5 flex flex-wrap items-center justify-between gap-3">
    <h1 class="text-3xl font-bold">Consultórios</h1>
    <a href="<?= $this->Url->build('/dashboard/consultorios/novo') ?>" class="btn-primary"><?= $this->element('icon', ['name' => 'plus']) ?> Novo consultório</a>
</div>
<form method="get" class="mb-5 flex gap-2">
    <input type="search" name="q" value="<?= h($q) ?>" placeholder="Buscar por nome ou e-mail" class="input">
    <button class="btn-secondary">Buscar</button>
</form>
<div class="card overflow-x-auto p-0!">
    <table class="w-full text-left text-base">
        <thead class="bg-slate-50 text-sm uppercase text-slate-500"><tr><th class="px-4 py-3">Nome</th><th class="px-4 py-3">Contato</th><th class="px-4 py-3">Clientes</th><th class="px-4 py-3">Situação</th><th class="px-4 py-3"></th></tr></thead>
        <tbody>
        <?php foreach ($tenants as $t) : ?>
            <tr class="border-t border-slate-100">
                <td class="px-4 py-3 font-semibold"><?= h($t->name) ?><div class="text-sm font-normal text-slate-500"><?= h($t->slug) ?></div></td>
                <td class="px-4 py-3"><?= h($t->email) ?><div class="text-sm text-slate-500"><?= h($t->phone) ?></div></td>
                <td class="px-4 py-3"><?= (int)($clientCounts[$t->id] ?? 0) ?></td>
                <td class="px-4 py-3"><?= $t->active ? '<span class="badge bg-emerald-100 text-emerald-900">Ativo</span>' : '<span class="badge bg-slate-200 text-slate-700">Inativo</span>' ?></td>
                <td class="px-4 py-3 text-right"><a href="<?= $this->Url->build('/dashboard/consultorios/' . $t->id) ?>" class="btn-secondary btn-sm">Abrir</a></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?= $this->element('pager') ?>
