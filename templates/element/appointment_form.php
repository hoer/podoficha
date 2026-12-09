<?php
/**
 * Formulário de atendimento.
 *
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Appointment $appointment
 * @var \App\Model\Entity\Client $client
 * @var array<int, string> $procedures
 */
$current = array_map('trim', explode(';', (string)$appointment->procedure_name));
$others = array_values(array_diff(array_filter($current), $procedures));
$dateValue = $appointment->date instanceof \Cake\I18n\Date ? $appointment->date->format('Y-m-d') : (string)$appointment->date;
?>
<?= $this->Form->create($appointment, ['type' => 'file', 'novalidate' => true]) ?>
<div class="card">
    <?= $this->Form->control('date', ['label' => 'Data do atendimento', 'type' => 'date', 'value' => $dateValue]) ?>

    <fieldset class="field <?= $appointment->getError('procedure_name') ? 'error' : '' ?>">
        <legend class="field-label">O que foi feito?</legend>
        <p class="help -mt-1 mb-3">Toque em um ou mais.</p>
        <div class="flex flex-wrap gap-2">
            <?php foreach ($procedures as $p) : ?>
                <label class="choice"><input type="checkbox" name="procedures[]" value="<?= h($p) ?>" <?= in_array($p, $current, true) ? 'checked' : '' ?>><span class="text-base! min-h-12! py-2! text-left"><?= h($p) ?></span></label>
            <?php endforeach; ?>
        </div>
        <label for="procedure-other" class="field-label mt-4 text-base">Outro procedimento</label>
        <input id="procedure-other" type="text" name="procedure_other" value="<?= h(implode('; ', $others)) ?>" class="input" placeholder="Escreva aqui se não estiver na lista">
        <?php if ($appointment->getError('procedure_name')) : ?>
            <p class="error-message"><?= h(current($appointment->getError('procedure_name'))) ?></p>
        <?php endif; ?>
    </fieldset>

    <?= $this->Form->control('notes', ['label' => 'Como foi / evolução', 'type' => 'textarea', 'rows' => 4, 'placeholder' => 'Ex.: unha melhorando, sem dor. Retorno em 15 dias.', 'required' => false]) ?>

    <div class="field">
        <span class="field-label">Fotos (opcional)</span>
        <label class="btn-secondary w-full cursor-pointer">
            <?= $this->element('icon', ['name' => 'camera', 'class' => 'w-7 h-7']) ?> Tirar ou escolher fotos
            <input type="file" name="photos[]" accept="image/*" capture="environment" multiple class="sr-only" data-photo-input="#appt-preview">
        </label>
        <div id="appt-preview" class="mt-3 flex flex-wrap gap-2"></div>
        <?php if (!empty($appointment->photos)) : ?>
            <div class="mt-3 flex flex-wrap gap-2">
                <?php foreach ($appointment->photos as $ph) : ?>
                    <img src="<?= $this->Url->build('/anamnese/fotos/' . $ph->id . '/arquivo') ?>" class="h-20 w-20 rounded-xl object-cover" alt="Foto">
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>
<div class="mt-6 grid gap-3 sm:grid-cols-2">
    <button type="submit" class="btn-primary btn-xl w-full"><?= $this->element('icon', ['name' => 'check', 'class' => 'w-7 h-7']) ?> Salvar atendimento</button>
    <a href="<?= $this->Url->build('/anamnese/clientes/' . $client->id) ?>" class="btn-ghost btn-xl w-full">Cancelar</a>
</div>
<?= $this->Form->end() ?>
