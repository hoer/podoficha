<?php
/**
 * Página inicial: somente o formulário de login.
 *
 * @var \App\View\AppView $this
 */
$this->assign('title', 'Entrar');
?>
<div class="text-center">
    <img src="<?= $this->Url->build('/img/icon.svg') ?>" alt="" class="mx-auto h-20 w-20 drop-shadow">
    <h1 class="mt-4 text-4xl font-extrabold tracking-tight text-brand-800">Podoficha</h1>
    <p class="mt-2 text-lg text-slate-600">Fichas de anamnese de podologia</p>
</div>

<div class="card mt-8">
    <?= $this->Flash->render() ?>
    <?= $this->Form->create(null, ['url' => '/', 'novalidate' => false]) ?>
        <?= $this->Form->control('email', [
            'label' => 'Seu e-mail',
            'type' => 'email',
            'required' => true,
            'autocomplete' => 'username',
            'autocapitalize' => 'none',
            'inputmode' => 'email',
            'placeholder' => 'nome@exemplo.com',
            'autofocus' => true,
        ]) ?>
        <?= $this->Form->control('password', [
            'label' => 'Sua senha',
            'type' => 'password',
            'required' => true,
            'autocomplete' => 'current-password',
            'placeholder' => '••••••••',
        ]) ?>
        <label class="mb-6 flex items-center gap-3 text-lg text-slate-700">
            <input type="checkbox" class="h-6 w-6 accent-brand-600" onclick="var p=document.getElementById('password');p.type=this.checked?'text':'password'">
            Mostrar a senha
        </label>
        <button type="submit" class="btn-primary btn-xl w-full">Entrar</button>
    <?= $this->Form->end() ?>
</div>
<p class="mt-6 text-center text-base text-slate-500">Esqueceu a senha? Fale com o suporte do Podoficha.</p>
