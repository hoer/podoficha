<?php
/**
 * Paginação simples (Anterior / Próxima).
 *
 * @var \App\View\AppView $this
 */
if (!$this->Paginator->hasPrev() && !$this->Paginator->hasNext()) {
    return;
}
$this->Paginator->setTemplates([
    'prevActive' => '<a class="btn-secondary" rel="prev" href="{{url}}">{{text}}</a>',
    'prevDisabled' => '',
    'nextActive' => '<a class="btn-secondary" rel="next" href="{{url}}">{{text}}</a>',
    'nextDisabled' => '',
]);
?>
<nav class="mt-6 flex items-center justify-between gap-3" aria-label="Páginas">
    <div><?= $this->Paginator->prev('‹ Anterior') ?></div>
    <div class="text-lg text-slate-600"><?= $this->Paginator->counter('Página {{page}} de {{pages}}') ?></div>
    <div><?= $this->Paginator->next('Próxima ›') ?></div>
</nav>
