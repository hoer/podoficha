<?php
/**
 * Formulário de cliente (usado no cadastro e na edição).
 *
 * Endereço: o CEP vem primeiro. Ao completar os 8 números, o endereço é buscado
 * (ViaCEP) pelo webroot/js/app.js e ela só completa número e complemento.
 * Os campos separados são juntados em um único texto (clients.address) pelo servidor.
 *
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Client $client
 */
use App\Utility\Address;

$parts = $client->address_parts;
$addr = [];
foreach (Address::FIELDS as $f) {
    $posted = $this->getRequest()->getData('address_' . $f);
    $addr[$f] = is_string($posted) ? $posted : $parts[$f];
}
$hasAddressError = (bool)$client->getError('address');
$hasExtra = $client->cpf || $client->address || $client->notes || $client->getError('cpf') || $hasAddressError
    || array_filter($addr) !== [];
?>
<?= $this->Form->create($client, ['novalidate' => true]) ?>
<div class="card">
    <?= $this->Form->control('name', ['label' => 'Nome completo', 'autocomplete' => 'off', 'autocapitalize' => 'words', 'placeholder' => 'Ex.: Maria da Silva']) ?>
    <?= $this->Form->control('phone', ['label' => 'Telefone / WhatsApp', 'type' => 'tel', 'inputmode' => 'tel', 'data-mask' => 'phone', 'placeholder' => '(11) 98888-7777', 'required' => false]) ?>
    <?= $this->Form->control('birth_date', ['label' => 'Data de nascimento', 'type' => 'date', 'max' => date('Y-m-d'), 'required' => false]) ?>

    <details class="group rounded-2xl border-2 border-dashed border-slate-300 p-4" <?= $hasExtra ? 'open' : '' ?>>
        <summary class="cursor-pointer list-none text-lg font-semibold text-brand-700">
            <span class="group-open:hidden">+ Mais informações (opcional)</span>
            <span class="hidden group-open:inline">− Mais informações (opcional)</span>
        </summary>
        <div class="mt-4">
            <?= $this->Form->control('cpf', ['label' => 'CPF', 'inputmode' => 'numeric', 'data-mask' => 'cpf', 'placeholder' => '000.000.000-00', 'required' => false]) ?>

            <fieldset class="mb-6 rounded-2xl bg-slate-50 p-4" data-address>
                <legend class="px-1 text-lg font-bold text-slate-800">Endereço (opcional)</legend>

                <div class="field<?= $hasAddressError ? ' error' : '' ?>">
                    <label class="field-label" for="address-cep">CEP</label>
                    <input type="text" name="address_cep" id="address-cep" class="input" value="<?= h($addr['cep']) ?>"
                           inputmode="numeric" autocomplete="postal-code" maxlength="9" placeholder="00000-000"
                           data-address-cep aria-describedby="address-cep-status">
                    <p class="help">Digite o CEP e o endereço aparece sozinho.</p>
                    <p id="address-cep-status" class="mt-2 text-base font-medium" data-address-status role="status" aria-live="polite" hidden></p>
                    <?php foreach ((array)$client->getError('address') as $err) : ?>
                        <p class="error-message" role="alert"><?= h($err) ?></p>
                    <?php endforeach; ?>
                </div>

                <?= $this->Form->control('address_logradouro', ['label' => 'Rua / Avenida', 'value' => $addr['logradouro'], 'maxlength' => 150, 'autocomplete' => 'off', 'data-address-field' => 'logradouro', 'required' => false, 'error' => false]) ?>

                <div class="grid gap-x-4 sm:grid-cols-2">
                    <?= $this->Form->control('address_numero', ['label' => 'Número', 'value' => $addr['numero'], 'maxlength' => 20, 'autocomplete' => 'off', 'placeholder' => 'Ex.: 123 ou s/n', 'data-address-field' => 'numero', 'required' => false, 'error' => false]) ?>
                    <?= $this->Form->control('address_complemento', ['label' => 'Complemento', 'value' => $addr['complemento'], 'maxlength' => 60, 'autocomplete' => 'off', 'placeholder' => 'Apto, bloco, casa...', 'data-address-field' => 'complemento', 'required' => false, 'error' => false]) ?>
                </div>

                <?= $this->Form->control('address_bairro', ['label' => 'Bairro', 'value' => $addr['bairro'], 'maxlength' => 80, 'autocomplete' => 'off', 'data-address-field' => 'bairro', 'required' => false, 'error' => false]) ?>

                <div class="grid gap-x-4 sm:grid-cols-[1fr_8rem]">
                    <?= $this->Form->control('address_cidade', ['label' => 'Cidade', 'value' => $addr['cidade'], 'maxlength' => 80, 'autocomplete' => 'off', 'data-address-field' => 'cidade', 'required' => false, 'error' => false]) ?>
                    <?= $this->Form->control('address_uf', [
                        'label' => 'UF',
                        'type' => 'select',
                        'options' => array_combine(Address::UFS, Address::UFS),
                        'empty' => '—',
                        'value' => $addr['uf'],
                        'data-address-field' => 'uf',
                        'required' => false,
                        'error' => false,
                    ]) ?>
                </div>

                <?php // Campo gravado no banco: preenchido pelo JavaScript e, de qualquer forma, remontado pelo servidor. ?>
                <?= $this->Form->hidden('address', ['value' => (string)$client->address, 'data-address-full' => true]) ?>
            </fieldset>

            <?= $this->Form->control('notes', ['label' => 'Anotações', 'type' => 'textarea', 'rows' => 3, 'placeholder' => 'Algo importante sobre o cliente', 'required' => false]) ?>
        </div>
    </details>
</div>
<div class="mt-6 grid gap-3 sm:grid-cols-2">
    <button type="submit" class="btn-primary btn-xl w-full"><?= $this->element('icon', ['name' => 'check', 'class' => 'w-7 h-7']) ?> Salvar</button>
    <a href="<?= $this->Url->build($client->isNew() ? '/anamnese' : '/anamnese/clientes/' . $client->id) ?>" class="btn-ghost btn-xl w-full">Cancelar</a>
</div>
<?= $this->Form->end() ?>
