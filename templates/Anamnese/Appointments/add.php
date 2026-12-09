<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Client $client
 */
$this->assign('title', 'Novo atendimento');
?>
<a href="<?= $this->Url->build('/anamnese/clientes/' . $client->id) ?>" class="mb-3 inline-flex items-center gap-1 text-lg font-semibold text-brand-700"><?= $this->element('icon', ['name' => 'back']) ?> <?= h($client->name) ?></a>
<h1 class="mb-5 text-3xl font-bold">Novo atendimento</h1>
<?= $this->element('appointment_form') ?>
