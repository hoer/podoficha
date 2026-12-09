<?php
/** @var string $message */
$class = 'bg-slate-100 text-slate-800 border-slate-300';
if (!isset($params['escape']) || $params['escape'] !== false) {
    $message = h($message);
}
?>
<div class="mb-4 rounded-2xl border-2 px-5 py-4 text-lg font-medium <?= $class ?>" role="status"><?= $message ?></div>
