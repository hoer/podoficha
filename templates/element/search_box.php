<?php
/**
 * Busca rápida de clientes (nome ou telefone).
 *
 * @var \App\View\AppView $this
 * @var string|null $q
 */
?>
<form method="get" action="<?= $this->Url->build('/anamnese/clientes') ?>" role="search" class="relative">
    <label for="busca" class="sr-only">Buscar cliente</label>
    <span class="pointer-events-none absolute inset-y-0 left-4 flex items-center text-slate-400"><?= $this->element('icon', ['name' => 'search', 'class' => 'w-7 h-7']) ?></span>
    <input id="busca" type="search" name="q" value="<?= h($q ?? '') ?>" placeholder="Buscar por nome ou telefone"
        class="block w-full min-h-16 rounded-2xl border-2 border-slate-300 bg-white pl-14 pr-28 text-xl shadow-sm outline-none focus:border-brand-500 focus:ring-4 focus:ring-brand-100" autocomplete="off" enterkeyhint="search">
    <button type="submit" class="btn-primary btn-sm absolute right-2 top-1/2 -translate-y-1/2">Buscar</button>
</form>
