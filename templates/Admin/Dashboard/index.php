<?php
/**
 * Visão geral do super admin.
 *
 * @var \App\View\AppView $this
 * @var array<string, int> $counts
 * @var iterable<\App\Model\Entity\Tenant> $recentTenants
 */
$this->assign('title', 'Painel administrativo');
$cards = [
    ['label' => 'Consultórios', 'value' => $counts['tenants'], 'sub' => $counts['tenantsActive'] . ' ativos', 'icon' => 'building'],
    ['label' => 'Podólogas', 'value' => $counts['podologas'], 'sub' => 'contas de acesso', 'icon' => 'users'],
    ['label' => 'Clientes', 'value' => $counts['clients'], 'sub' => 'em todos os consultórios', 'icon' => 'user'],
    ['label' => 'Fichas de anamnese', 'value' => $counts['anamneses'], 'sub' => 'total', 'icon' => 'clipboard'],
    ['label' => 'Atendimentos', 'value' => $counts['appointments'], 'sub' => 'registrados', 'icon' => 'calendar'],
];
?>
<div class="mb-6 flex flex-wrap items-center justify-between gap-3">
    <h1 class="text-3xl font-bold">Visão geral</h1>
    <a href="<?= $this->Url->build('/dashboard/consultorios/novo') ?>" class="btn-primary"><?= $this->element('icon', ['name' => 'plus']) ?> Novo consultório</a>
</div>
<div class="grid grid-cols-2 gap-4 lg:grid-cols-5">
    <?php foreach ($cards as $c) : ?>
        <div class="card">
            <div class="flex items-center gap-2 text-slate-500"><?= $this->element('icon', ['name' => $c['icon'], 'class' => 'w-5 h-5']) ?><span class="text-base font-semibold"><?= h($c['label']) ?></span></div>
            <p class="mt-2 text-4xl font-extrabold text-slate-900"><?= number_format($c['value'], 0, ',', '.') ?></p>
            <p class="text-sm text-slate-500"><?= h($c['sub']) ?></p>
        </div>
    <?php endforeach; ?>
</div>

<section class="mt-8">
    <div class="mb-3 flex items-center justify-between">
        <h2 class="text-xl font-bold">Consultórios recentes</h2>
        <a href="<?= $this->Url->build('/dashboard/consultorios') ?>" class="font-semibold text-brand-700 underline">Ver todos</a>
    </div>
    <div class="card overflow-x-auto p-0!">
        <table class="w-full text-left text-base">
            <thead class="bg-slate-50 text-sm uppercase text-slate-500"><tr><th class="px-4 py-3">Nome</th><th class="px-4 py-3">E-mail</th><th class="px-4 py-3">Criado em</th><th class="px-4 py-3">Situação</th></tr></thead>
            <tbody>
            <?php foreach ($recentTenants as $t) : ?>
                <tr class="border-t border-slate-100">
                    <td class="px-4 py-3 font-semibold"><a class="text-brand-700 hover:underline" href="<?= $this->Url->build('/dashboard/consultorios/' . $t->id) ?>"><?= h($t->name) ?></a></td>
                    <td class="px-4 py-3"><?= h($t->email) ?></td>
                    <td class="px-4 py-3"><?= $this->Fmt->date($t->created) ?></td>
                    <td class="px-4 py-3"><?= $t->active ? '<span class="badge bg-emerald-100 text-emerald-900">Ativo</span>' : '<span class="badge bg-slate-200 text-slate-700">Inativo</span>' ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>
