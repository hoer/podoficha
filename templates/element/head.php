<?php
/**
 * <head> comum a todos os layouts.
 *
 * @var \App\View\AppView $this
 */
?>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<meta name="theme-color" content="#138372">
<meta name="robots" content="noindex, nofollow">
<meta name="apple-mobile-web-app-capable" content="yes">
<meta name="mobile-web-app-capable" content="yes">
<meta name="apple-mobile-web-app-title" content="Podoficha">
<title><?= h($this->fetch('title') ? $this->fetch('title') . ' · Podoficha' : 'Podoficha') ?></title>
<link rel="manifest" href="<?= $this->Url->build('/manifest.webmanifest') ?>">
<link rel="icon" href="<?= $this->Url->build('/img/icon.svg') ?>" type="image/svg+xml">
<link rel="apple-touch-icon" href="<?= $this->Url->build('/img/icon-192.png') ?>">
<?= $this->Html->css('app.css?v=' . (is_file(WWW_ROOT . 'css/app.css') ? filemtime(WWW_ROOT . 'css/app.css') : '1')) ?>
<?= $this->fetch('css') ?>
