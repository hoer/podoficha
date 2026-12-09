<?php
/**
 * Tela inicial da podóloga.
 *
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\Client> $recent
 * @var iterable<\App\Model\Entity\Appointment> $today
 * @var int $totalClients
 * @var \App\Model\Entity\User $currentUser
 */
$this->assign('title', 'Início');
$firstName = explode(' ', trim((string)$currentUser->name))[0];
$hour = (int)date('G');
$greeting = $hour < 12 ? 'Bom dia' : ($hour < 18 ? 'Boa tarde' : 'Boa noite');
?>
<h1 class="text-3xl font-bold text-slate-900"><?= $greeting ?>, <?= h($firstName) ?>!</h1>
<p class="mt-1 text-lg text-slate-600">O que você quer fazer agora?</p>

<div class="mt-6 grid gap-4 md:grid-cols-[1fr_auto] md:items-center">
    <?= $this->element('search_box') ?>
    <a href="<?= $this->Url->build('/anamnese/clientes/novo') ?>" class="btn-primary btn-xl w-full md:w-auto">
        <?= $this->element('icon', ['name' => 'plus', 'class' => 'w-8 h-8']) ?> Novo cliente
    </a>
</div>

<?php if ($today->count() > 0) : ?>
<section class="mt-8">
    <h2 class="mb-3 text-xl font-bold text-slate-800">Atendimentos de hoje</h2>
    <div class="grid gap-3">
        <?php foreach ($today as $a) : ?>
            <a href="<?= $this->Url->build('/anamnese/clientes/' . $a->client_id) ?>" class="flex items-center justify-between rounded-2xl border border-emerald-200 bg-emerald-50 p-4">
                <span>
                    <span class="block text-lg font-semibold"><?= h($a->client->name) ?></span>
                    <span class="block text-base text-slate-600"><?= h($a->procedure_name) ?></span>
                </span>
                <?= $this->element('icon', ['name' => 'next', 'class' => 'w-6 h-6 text-slate-400']) ?>
            </a>
        <?php endforeach; ?>
    </div>
</section>
<?php endif; ?>

<section class="mt-8">
    <div class="mb-3 flex items-end justify-between">
        <h2 class="text-xl font-bold text-slate-800">Clientes recentes</h2>
        <?php if ($totalClients > 0) : ?>
            <a href="<?= $this->Url->build('/anamnese/clientes') ?>" class="text-lg font-semibold text-brand-700 underline underline-offset-4">Ver todos (<?= $totalClients ?>)</a>
        <?php endif; ?>
    </div>
    <?php if ($recent->count() === 0) : ?>
        <div class="card text-center">
            <p class="text-xl font-semibold">Nenhum cliente ainda.</p>
            <p class="mt-1 text-lg text-slate-600">Toque em <strong>Novo cliente</strong> para começar.</p>
        </div>
    <?php else : ?>
        <div class="grid gap-3 md:grid-cols-2">
            <?php foreach ($recent as $client) : ?>
                <?= $this->element('client_row', ['client' => $client]) ?>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>
