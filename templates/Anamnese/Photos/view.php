<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Photo $photo
 */
$this->assign('title', 'Foto');
$feet = ['esquerdo' => 'Pé esquerdo', 'direito' => 'Pé direito', 'ambos' => 'Os dois pés'];
?>
<a href="<?= $this->Url->build('/anamnese/clientes/' . $photo->client_id . '#fotos') ?>" class="mb-3 inline-flex items-center gap-1 text-lg font-semibold text-brand-700"><?= $this->element('icon', ['name' => 'back']) ?> <?= h($photo->client->name) ?></a>
<div class="card p-2!">
    <img src="<?= $this->Url->build('/anamnese/fotos/' . $photo->id . '/arquivo') ?>" alt="<?= h($photo->caption ?: 'Foto do pé') ?>" class="w-full rounded-2xl">
</div>
<div class="mt-4 text-lg">
    <p class="font-semibold"><?= $this->Fmt->dateTime($photo->created) ?></p>
    <?php if ($photo->foot) : ?><p class="text-slate-600"><?= h($feet[$photo->foot] ?? $photo->foot) ?></p><?php endif; ?>
    <?php if ($photo->caption) : ?><p class="text-slate-600"><?= h($photo->caption) ?></p><?php endif; ?>
</div>
<div class="mt-8 text-center">
    <?= $this->Form->postLink('Apagar foto', '/anamnese/fotos/' . $photo->id . '/apagar', [
        'class' => 'btn-danger',
        'confirm' => 'Apagar esta foto?',
    ]) ?>
</div>
