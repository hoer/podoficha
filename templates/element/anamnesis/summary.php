<?php
/**
 * Resumo das respostas da ficha.
 *
 * @var \App\View\AppView $this
 * @var array $summary
 * @var bool|null $compact
 */
$compact = $compact ?? false;
?>
<div class="<?= $compact ? 'grid gap-3 grid-cols-2' : 'grid gap-4 md:grid-cols-2' ?>">
    <?php foreach ($summary as $i => $section) : ?>
        <section class="print-break <?= $compact ? 'border border-slate-300 rounded-lg p-2' : 'card' ?>">
            <h2 class="<?= $compact ? 'mb-1 text-[11pt] font-bold uppercase text-brand-800' : 'mb-3 text-xl font-bold text-brand-800' ?>"><?= ($i + 1) . '. ' . h($section['title']) ?></h2>
            <dl class="<?= $compact ? 'text-[9.5pt]' : 'text-lg' ?>">
                <?php foreach ($section['rows'] as $row) : ?>
                    <div class="flex justify-between gap-3 border-b border-slate-100 <?= $compact ? 'py-0.5' : 'py-2' ?> last:border-0">
                        <dt class="text-slate-600"><?= h($row['label']) ?></dt>
                        <dd class="text-right font-semibold <?= $row['positive'] ? 'text-amber-700' : 'text-slate-900' ?>"><?= nl2br(h($row['value'])) ?></dd>
                    </div>
                <?php endforeach; ?>
            </dl>
        </section>
    <?php endforeach; ?>
</div>
