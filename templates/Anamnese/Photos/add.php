<?php
/**
 * Enviar fotos dos pés (abre a câmera no celular).
 *
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Client $client
 * @var int|null $anamnesisId
 * @var array $back
 */
$this->assign('title', 'Fotos dos pés');
?>
<a href="<?= $this->Url->build('/anamnese/clientes/' . $client->id) ?>" class="mb-3 inline-flex items-center gap-1 text-lg font-semibold text-brand-700"><?= $this->element('icon', ['name' => 'back']) ?> <?= h($client->name) ?></a>
<h1 class="mb-5 text-3xl font-bold">Fotos dos pés</h1>

<?= $this->Form->create(null, ['type' => 'file', 'url' => '/anamnese/clientes/' . $client->id . '/fotos/nova' . ($anamnesisId ? '?ficha=' . $anamnesisId : '')]) ?>
<div class="card">
    <label class="flex min-h-48 cursor-pointer flex-col items-center justify-center gap-3 rounded-3xl border-4 border-dashed border-brand-300 bg-brand-50 p-6 text-center text-brand-800 hover:bg-brand-100">
        <?= $this->element('icon', ['name' => 'camera', 'class' => 'w-16 h-16']) ?>
        <span class="text-2xl font-bold">Toque para tirar a foto</span>
        <span class="text-base text-brand-700">ou escolher da galeria</span>
        <input type="file" name="photos[]" accept="image/*" capture="environment" multiple class="sr-only" data-photo-input="#photo-preview">
    </label>
    <div id="photo-preview" class="mt-4 flex flex-wrap gap-2"></div>

    <fieldset class="mt-6">
        <legend class="field-label">Qual pé?</legend>
        <div class="flex flex-wrap gap-2">
            <label class="choice"><input type="radio" name="foot" value="esquerdo"><span>Esquerdo</span></label>
            <label class="choice"><input type="radio" name="foot" value="direito"><span>Direito</span></label>
            <label class="choice"><input type="radio" name="foot" value="ambos"><span>Os dois</span></label>
        </div>
    </fieldset>
    <div class="field mt-6">
        <label for="caption" class="field-label">Descrição (opcional)</label>
        <input id="caption" type="text" name="caption" class="input" placeholder="Ex.: antes do tratamento">
    </div>
</div>
<div class="mt-6 grid gap-3 sm:grid-cols-2">
    <button type="submit" class="btn-primary btn-xl w-full"><?= $this->element('icon', ['name' => 'check', 'class' => 'w-7 h-7']) ?> Salvar fotos</button>
    <a href="<?= $this->Url->build($back) ?>" class="btn-ghost btn-xl w-full">Cancelar</a>
</div>
<?= $this->Form->end() ?>
