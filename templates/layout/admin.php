<?php
/**
 * Layout do painel do super admin (/dashboard).
 *
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\User|null $currentUser
 */
$here = $this->request->getPath();
$nav = [
    ['url' => '/dashboard', 'label' => 'Visão geral', 'icon' => 'chart', 'active' => rtrim($here, '/') === '/dashboard'],
    ['url' => '/dashboard/consultorios', 'label' => 'Consultórios', 'icon' => 'building', 'active' => str_starts_with($here, '/dashboard/consultorios') || str_starts_with($here, '/dashboard/tenants')],
    ['url' => '/dashboard/usuarios', 'label' => 'Usuários', 'icon' => 'users', 'active' => str_starts_with($here, '/dashboard/usuarios') || str_starts_with($here, '/dashboard/users')],
];
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <?= $this->element('head') ?>
</head>
<body class="min-h-screen bg-slate-100">
    <header class="sticky top-0 z-30 bg-slate-900 text-white shadow">
        <div class="mx-auto flex max-w-6xl flex-wrap items-center justify-between gap-3 px-4 py-3">
            <a href="<?= $this->Url->build('/dashboard') ?>" class="flex items-center gap-3">
                <img src="<?= $this->Url->build('/img/icon.svg') ?>" alt="" class="h-10 w-10 rounded-xl bg-white p-1">
                <span>
                    <span class="block text-xl font-bold leading-tight">Podoficha</span>
                    <span class="block text-sm text-slate-300">Administração</span>
                </span>
            </a>
            <div class="flex items-center gap-2">
                <span class="hidden sm:block text-slate-300"><?= h($currentUser?->name) ?></span>
                <?= $this->Form->postLink(
                    $this->element('icon', ['name' => 'logout', 'class' => 'w-5 h-5']) . '<span>Sair</span>',
                    '/sair',
                    ['escapeTitle' => false, 'class' => 'flex items-center gap-2 rounded-xl px-3 py-2 font-semibold hover:bg-white/10'],
                ) ?>
            </div>
        </div>
        <nav class="mx-auto flex max-w-6xl gap-1 overflow-x-auto px-2 pb-2" aria-label="Menu">
            <?php foreach ($nav as $item) : ?>
                <a href="<?= $this->Url->build($item['url']) ?>" class="flex shrink-0 items-center gap-2 rounded-xl px-4 py-2 font-semibold <?= $item['active'] ? 'bg-white text-slate-900' : 'text-slate-200 hover:bg-white/10' ?>">
                    <?= $this->element('icon', ['name' => $item['icon'], 'class' => 'w-5 h-5']) ?><?= h($item['label']) ?>
                </a>
            <?php endforeach; ?>
        </nav>
    </header>
    <main class="mx-auto max-w-6xl px-4 py-6">
        <?= $this->Flash->render() ?>
        <?= $this->fetch('content') ?>
    </main>
    <?= $this->Html->script('app.js?v=' . (is_file(WWW_ROOT . 'js/app.js') ? filemtime(WWW_ROOT . 'js/app.js') : '1')) ?>
    <?= $this->fetch('script') ?>
</body>
</html>
