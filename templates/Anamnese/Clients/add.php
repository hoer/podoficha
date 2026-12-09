<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Client $client
 */
$this->assign('title', 'Novo cliente');
?>
<h1 class="mb-5 text-3xl font-bold">Novo cliente</h1>
<?= $this->element('client_form', ['client' => $client]) ?>
