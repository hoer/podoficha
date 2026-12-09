<?php
/** @var string $message */
if (!isset($params['escape']) || $params['escape'] !== false) {
    $message = h($message);
}
?>
<div class="mb-4 flex items-start gap-3 rounded-2xl border-2 border-emerald-300 bg-emerald-50 px-5 py-4 text-lg font-semibold text-emerald-900" role="status">
    <?= $this->element('icon', ['name' => 'check', 'class' => 'w-7 h-7 shrink-0']) ?><span><?= $message ?></span>
</div>
