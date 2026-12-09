<?php
/**
 * Layout do painel da podóloga (/anamnese). Pensado primeiro para celular/tablet.
 *
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\User|null $currentUser
 */
$here = $this->request->getPath();
$nav = [
    ['url' => '/anamnese', 'label' => 'Início', 'icon' => 'home', 'active' => $here === '/anamnese' || $here === '/anamnese/'],
    ['url' => '/anamnese/clientes', 'label' => 'Clientes', 'icon' => 'users', 'active' => str_starts_with($here, '/anamnese/clientes') && $here !== '/anamnese/clientes/novo'],
    ['url' => '/anamnese/clientes/novo', 'label' => 'Novo', 'icon' => 'plus', 'active' => $here === '/anamnese/clientes/novo'],
    ['url' => '/anamnese/minha-conta', 'label' => 'Conta', 'icon' => 'user', 'active' => str_starts_with($here, '/anamnese/minha-conta')],
];
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <?= $this->element('head') ?>
</head>
<?php $focusMode = (bool)$this->fetch('focusMode'); ?>
<body class="min-h-screen <?= $focusMode ? 'pb-6' : 'pb-28' ?> md:pb-10">
    <header class="no-print sticky top-0 z-30 bg-brand-700 text-white shadow">
        <div class="mx-auto flex max-w-5xl items-center justify-between gap-3 px-4 py-3">
            <a href="<?= $this->Url->build('/anamnese') ?>" class="flex items-center gap-3 min-w-0">
                <img src="<?= $this->Url->build('/img/icon.svg') ?>" alt="" class="h-10 w-10 rounded-xl bg-white p-1">
                <span class="min-w-0">
                    <span class="block text-xl font-bold leading-tight">Podoficha</span>
                    <?php if (!empty($currentUser?->tenant)) : ?>
                        <span class="block truncate text-sm text-brand-100"><?= h($currentUser->tenant->name) ?></span>
                    <?php endif; ?>
                </span>
            </a>
            <nav class="hidden md:flex items-center gap-1" aria-label="Menu">
                <?php foreach ($nav as $item) : ?>
                    <a href="<?= $this->Url->build($item['url']) ?>" class="flex items-center gap-2 rounded-xl px-4 py-2 text-lg font-semibold <?= $item['active'] ? 'bg-white/20' : 'hover:bg-white/10' ?>">
                        <?= $this->element('icon', ['name' => $item['icon'], 'class' => 'w-5 h-5']) ?><?= h($item['label']) ?>
                    </a>
                <?php endforeach; ?>
            </nav>
            <?= $this->Form->postLink(
                $this->element('icon', ['name' => 'logout', 'class' => 'w-6 h-6']) . '<span>Sair</span>',
                '/sair',
                ['escapeTitle' => false, 'class' => 'flex items-center gap-2 rounded-xl px-3 py-2 text-lg font-semibold hover:bg-white/10'],
            ) ?>
        </div>
    </header>

    <main class="mx-auto max-w-5xl px-4 py-5 md:py-8">
        <?= $this->Flash->render() ?>
        <?= $this->fetch('content') ?>
    </main>

    <?php if (!$focusMode) : ?>
    <nav class="no-print fixed inset-x-0 bottom-0 z-30 border-t border-slate-200 bg-white/95 backdrop-blur md:hidden" aria-label="Menu" style="padding-bottom: env(safe-area-inset-bottom)">
        <div class="grid grid-cols-4">
            <?php foreach ($nav as $item) : ?>
                <a href="<?= $this->Url->build($item['url']) ?>" class="flex flex-col items-center gap-1 py-3 text-sm font-semibold <?= $item['active'] ? 'text-brand-700' : 'text-slate-500' ?>">
                    <?php if ($item['icon'] === 'plus') : ?>
                        <span class="-mt-7 flex h-14 w-14 items-center justify-center rounded-full bg-brand-600 text-white shadow-lg ring-4 ring-white"><?= $this->element('icon', ['name' => 'plus', 'class' => 'w-8 h-8']) ?></span>
                    <?php else : ?>
                        <?= $this->element('icon', ['name' => $item['icon'], 'class' => 'w-7 h-7']) ?>
                    <?php endif; ?>
                    <?= h($item['label']) ?>
                </a>
            <?php endforeach; ?>
        </div>
    </nav>
    <?php endif; ?>
    <?= $this->Html->script('app.js?v=' . (is_file(WWW_ROOT . 'js/app.js') ? filemtime(WWW_ROOT . 'js/app.js') : '1')) ?>
    <?= $this->fetch('script') ?>
</body>
</html>
