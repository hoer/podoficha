<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\User $user
 * @var \App\Model\Entity\Tenant|null $tenant
 * @var array<int, string> $tenantList
 * @var string $suggestedPassword
 */
$this->assign('title', 'Novo acesso');
$role = $this->request->getData('role', 'podologa');
?>
<h1 class="mb-1 text-3xl font-bold">Novo acesso</h1>
<p class="mb-5 text-slate-600"><?= $tenant ? 'Consultório: <strong>' . h($tenant->name) . '</strong>' : 'Crie uma podóloga (ligada a um consultório) ou outro super admin.' ?></p>
<?= $this->Form->create($user, ['novalidate' => true]) ?>
<div class="card max-w-2xl">
    <?php if (!$tenant) : ?>
        <fieldset class="field">
            <legend class="field-label">Perfil</legend>
            <div class="flex gap-2">
                <label class="choice"><input type="radio" name="role" value="podologa" <?= $role !== 'admin' ? 'checked' : '' ?>><span>Podóloga</span></label>
                <label class="choice"><input type="radio" name="role" value="admin" <?= $role === 'admin' ? 'checked' : '' ?>><span>Super admin</span></label>
            </div>
        </fieldset>
        <?= $this->Form->control('tenant_id', ['label' => 'Consultório (para podóloga)', 'options' => $tenantList, 'empty' => '— escolha —', 'required' => false]) ?>
    <?php endif; ?>
    <?= $this->Form->control('name', ['label' => 'Nome']) ?>
    <?= $this->Form->control('email', ['label' => 'E-mail (usado para entrar)', 'type' => 'email']) ?>
    <?= $this->Form->control('password', ['label' => 'Senha inicial', 'type' => 'text', 'value' => $this->request->getData('password', $suggestedPassword), 'help' => 'Sugestão gerada. Anote e passe para a pessoa.', 'autocomplete' => 'off']) ?>
    <div class="flex gap-3">
        <button type="submit" class="btn-primary">Criar acesso</button>
        <a href="<?= $this->Url->build($tenant ? '/dashboard/consultorios/' . $tenant->id : '/dashboard/usuarios') ?>" class="btn-ghost">Cancelar</a>
    </div>
</div>
<?= $this->Form->end() ?>
