<?php
/**
 * Layout da página inicial (somente login).
 *
 * @var \App\View\AppView $this
 */
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <?= $this->element('head') ?>
</head>
<body class="min-h-screen bg-gradient-to-b from-brand-50 to-white">
    <main class="mx-auto flex min-h-screen max-w-md flex-col justify-center px-5 py-10">
        <?= $this->fetch('content') ?>
    </main>
</body>
</html>
