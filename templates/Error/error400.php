<?php
/**
 * @var \App\View\AppView $this
 * @var string $message
 * @var string $url
 */
use Cake\Core\Configure;

$this->setLayout('error');

if (Configure::read('debug')) :
    $this->setLayout('dev_error');

    $this->assign('title', $message);
    $this->assign('templateName', 'error400.php');

    $this->start('file');
    echo $this->element('auto_table_warning');
    $this->end();
endif;
?>
<?php $code = isset($code) ? (int)$code : 404; ?>
<div class="text-6xl font-black text-brand-600"><?= $code === 404 ? '404' : h((string)$code) ?></div>
<h1 class="mt-3 text-2xl font-bold">
    <?= $code === 404 ? 'Página não encontrada' : ($code === 403 ? 'Acesso não permitido' : 'Não foi possível abrir esta página') ?>
</h1>
<p class="mt-3 text-lg text-slate-600">
    <?= $code === 404 ? 'O endereço não existe ou o registro não pertence ao seu consultório.' : 'Volte para o início e tente de novo.' ?>
</p>
<?php if (Configure::read('debug')) : ?>
    <p class="mt-3 text-sm text-slate-500"><?= h($message) ?> — <?= h($url) ?></p>
<?php endif; ?>
