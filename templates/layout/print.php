<?php
/**
 * Layout de impressão (A4). Use "Imprimir" → "Salvar como PDF" no navegador.
 *
 * @var \App\View\AppView $this
 */
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <?= $this->element('head') ?>
</head>
<body class="bg-slate-200 print:bg-white">
    <div class="no-print sticky top-0 z-10 flex flex-wrap items-center justify-center gap-3 bg-slate-800 px-4 py-3">
        <button type="button" onclick="window.print()" class="btn-primary">
            <?= $this->element('icon', ['name' => 'print']) ?> Imprimir / salvar PDF
        </button>
        <a href="javascript:history.back()" class="btn-secondary">Voltar</a>
    </div>
    <main class="mx-auto my-6 max-w-[210mm] bg-white p-[12mm] text-[11pt] leading-snug shadow print:m-0 print:max-w-none print:p-0 print:shadow-none">
        <?= $this->fetch('content') ?>
    </main>
</body>
</html>
