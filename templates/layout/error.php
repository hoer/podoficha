<?php
/**
 * Layout das páginas de erro (produção).
 *
 * @var \App\View\AppView $this
 */
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <?= $this->element('head') ?>
</head>
<body class="min-h-screen bg-brand-50">
    <main class="mx-auto flex min-h-screen max-w-md flex-col justify-center px-6 py-10 text-center">
        <img src="<?= $this->Url->build('/img/icon.svg') ?>" alt="" class="mx-auto mb-6 h-16 w-16">
        <?= $this->fetch('content') ?>
        <a href="<?= $this->Url->build('/') ?>" class="btn-primary mt-8">Voltar ao início</a>
    </main>
</body>
</html>
