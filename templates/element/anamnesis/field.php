<?php
/**
 * Renderiza um campo do modelo de anamnese.
 *
 * @var \App\View\AppView $this
 * @var array<string, mixed> $field
 * @var array<string, mixed> $answers
 */
use App\Anamnesis\Template;

$name = $field['name'];
$value = $answers[$name] ?? null;
$id = 'f_' . $name;
$choiceBtn = function (string $inputName, string $val, string $label, bool $checked, string $type = 'radio', string $extra = '') {
    return sprintf(
        '<label class="choice %s"><input type="%s" name="%s" value="%s"%s><span>%s</span></label>',
        h($extra),
        $type,
        h($inputName),
        h($val),
        $checked ? ' checked' : '',
        h($label),
    );
};
?>
<?php if ($field['type'] === 'yesno') : ?>
    <fieldset class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
        <legend class="sr-only"><?= h($field['label']) ?></legend>
        <div class="flex flex-wrap items-center justify-between gap-3">
            <p class="text-xl font-semibold text-slate-900" aria-hidden="true"><?= h($field['label']) ?></p>
            <div class="flex gap-2">
                <?= $choiceBtn($name, 'sim', 'Sim', $value === 'sim', 'radio', 'yes') ?>
                <?= $choiceBtn($name, 'nao', 'Não', $value === 'nao', 'radio', 'no') ?>
            </div>
        </div>
        <?php if (!empty($field['detail'])) : ?>
            <div class="mt-3" data-detail-for="<?= h($name) ?>">
                <label for="<?= h($id) ?>_d" class="field-label text-base"><?= h($field['detail']) ?></label>
                <input id="<?= h($id) ?>_d" type="text" name="<?= h($name) ?>_detalhe" value="<?= h($answers[$name . '_detalhe'] ?? '') ?>" class="input" autocomplete="off">
            </div>
        <?php endif; ?>
    </fieldset>

<?php elseif ($field['type'] === 'choice') : ?>
    <fieldset class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
        <legend class="float-left mb-3 w-full text-xl font-semibold"><?= h($field['label']) ?></legend>
        <div class="clear-both flex flex-wrap gap-2">
            <?php foreach ($field['options'] as $opt) : ?>
                <?= $choiceBtn($name, $opt, $opt, $value === $opt) ?>
            <?php endforeach; ?>
        </div>
    </fieldset>

<?php elseif ($field['type'] === 'multi') : ?>
    <fieldset class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
        <legend class="float-left mb-1 w-full text-xl font-semibold"><?= h($field['label']) ?></legend>
        <p class="clear-both mb-3 text-base text-slate-500">Pode marcar mais de um.</p>
        <input type="hidden" name="<?= h($name) ?>" value="">
        <div class="flex flex-wrap gap-2">
            <?php foreach ($field['options'] as $opt) : ?>
                <?= $choiceBtn($name . '[]', $opt, $opt, in_array($opt, (array)$value, true), 'checkbox') ?>
            <?php endforeach; ?>
        </div>
    </fieldset>

<?php elseif ($field['type'] === 'sides') : ?>
    <fieldset>
        <legend class="sr-only"><?= h($field['label']) ?></legend>
        <input type="hidden" name="<?= h($name) ?>" value="">
        <div class="grid gap-3">
            <?php foreach ($field['items'] as $key => $label) : ?>
                <?php $sides = (array)(($value ?? [])[$key] ?? []); ?>
                <div class="flex flex-wrap items-center justify-between gap-3 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
                    <p class="text-lg font-semibold text-slate-900"><?= h($label) ?></p>
                    <div class="flex gap-2" role="group" aria-label="<?= h($label) ?>">
                        <?php foreach (Template::SIDES as $s => $sLabel) : ?>
                            <?= $choiceBtn($name . '[' . $key . '][]', $s, $sLabel, in_array($s, $sides, true), 'checkbox', 'yes') ?>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </fieldset>

<?php elseif ($field['type'] === 'sidechoice') : ?>
    <fieldset class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
        <legend class="float-left mb-3 w-full text-xl font-semibold"><?= h($field['label']) ?></legend>
        <div class="clear-both grid gap-4 md:grid-cols-2">
            <?php foreach (Template::SIDES as $s => $sLabel) : ?>
                <div>
                    <p class="mb-2 text-base font-bold uppercase tracking-wide text-slate-500">Pé <?= h(mb_strtolower($sLabel)) ?></p>
                    <div class="flex flex-wrap gap-2">
                        <?php foreach ($field['options'] as $opt) : ?>
                            <?= $choiceBtn($name . '[' . $s . ']', $opt, $opt, (($value ?? [])[$s] ?? null) === $opt) ?>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </fieldset>

<?php elseif ($field['type'] === 'text') : ?>
    <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
        <label for="<?= h($id) ?>" class="field-label text-xl"><?= h($field['label']) ?></label>
        <input id="<?= h($id) ?>" type="text" name="<?= h($name) ?>" value="<?= h((string)$value) ?>" class="input <?= !empty($field['short']) ? 'max-w-40' : '' ?>" <?= !empty($field['inputmode']) ? 'inputmode="' . h($field['inputmode']) . '"' : '' ?> autocomplete="off">
    </div>

<?php elseif ($field['type'] === 'textarea') : ?>
    <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
        <label for="<?= h($id) ?>" class="field-label text-xl"><?= h($field['label']) ?></label>
        <textarea id="<?= h($id) ?>" name="<?= h($name) ?>" rows="4" class="input" placeholder="<?= h($field['placeholder'] ?? '') ?>"><?= h((string)$value) ?></textarea>
    </div>
<?php endif; ?>
