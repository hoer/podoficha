<?php
/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\User> $users
 * @var bool $showTenant
 */
?>
<div class="card overflow-x-auto p-0!">
    <table class="w-full text-left text-base">
        <thead class="bg-slate-50 text-sm uppercase text-slate-500"><tr>
            <th class="px-4 py-3">Nome</th><th class="px-4 py-3">E-mail</th>
            <?php if ($showTenant) : ?><th class="px-4 py-3">Consultório</th><?php endif; ?>
            <th class="px-4 py-3">Perfil</th><th class="px-4 py-3">Último acesso</th><th class="px-4 py-3">Situação</th><th class="px-4 py-3"></th>
        </tr></thead>
        <tbody>
        <?php foreach ($users as $u) : ?>
            <tr class="border-t border-slate-100 align-middle">
                <td class="px-4 py-3 font-semibold"><?= h($u->name) ?></td>
                <td class="px-4 py-3"><?= h($u->email) ?></td>
                <?php if ($showTenant) : ?><td class="px-4 py-3"><?= $u->tenant ? $this->Html->link($u->tenant->name, '/dashboard/consultorios/' . $u->tenant->id, ['class' => 'text-brand-700 hover:underline']) : '—' ?></td><?php endif; ?>
                <td class="px-4 py-3"><?= $u->role === 'admin' ? 'Super admin' : 'Podóloga' ?></td>
                <td class="px-4 py-3"><?= $u->last_login ? $this->Fmt->dateTime($u->last_login) : 'Nunca' ?></td>
                <td class="px-4 py-3"><?= $u->active ? '<span class="badge bg-emerald-100 text-emerald-900">Ativo</span>' : '<span class="badge bg-slate-200 text-slate-700">Inativo</span>' ?></td>
                <td class="px-4 py-3">
                    <div class="flex flex-wrap justify-end gap-2">
                        <a href="<?= $this->Url->build('/dashboard/usuarios/' . $u->id . '/editar') ?>" class="btn-secondary btn-sm">Editar</a>
                        <a href="<?= $this->Url->build('/dashboard/usuarios/' . $u->id . '/senha') ?>" class="btn-secondary btn-sm"><?= $this->element('icon', ['name' => 'key', 'class' => 'w-5 h-5']) ?> Senha</a>
                        <?= $this->Form->postLink($u->active ? 'Desativar' : 'Ativar', '/dashboard/usuarios/' . $u->id . '/ativar', [
                            'class' => $u->active ? 'btn-danger btn-sm' : 'btn-primary btn-sm',
                            'confirm' => $u->active ? 'Desativar o acesso de ' . $u->name . '?' : 'Ativar o acesso de ' . $u->name . '?',
                        ]) ?>
                    </div>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
