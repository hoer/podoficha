<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Client $client
 * @var \App\Model\Entity\Appointment $appointment
 */
$this->assign('title', 'Editar atendimento');
?>
<a href="<?= $this->Url->build('/anamnese/clientes/' . $client->id) ?>" class="mb-3 inline-flex items-center gap-1 text-lg font-semibold text-brand-700"><?= $this->element('icon', ['name' => 'back']) ?> <?= h($client->name) ?></a>
<h1 class="mb-5 text-3xl font-bold">Editar atendimento</h1>
<?= $this->element('appointment_form') ?>
<div class="mt-8 text-center">
    <?= $this->Form->postLink('Apagar este atendimento', '/anamnese/atendimentos/' . $appointment->id . '/apagar', [
        'class' => 'text-base font-semibold text-red-700 underline',
        'confirm' => 'Apagar este atendimento?',
    ]) ?>
</div>
