<?php
declare(strict_types=1);

/*
 * Plugins carregados pelo app.
 *
 * - onlyDebug: carrega só com DEBUG=true
 * - onlyCli: carrega só na linha de comando
 * - optional: não dá erro se o plugin não estiver instalado (ex.: composer install --no-dev)
 */
$plugins = [
    'DebugKit' => ['onlyDebug' => true, 'optional' => true],
    'Bake' => ['onlyCli' => true, 'optional' => true],
    'Migrations' => ['onlyCli' => true],
    'Authentication' => [],
];

// Permite desligar a barra do DebugKit (ex.: para tirar prints) com DEBUG_KIT="false" no .env
if (!filter_var(\Cake\Core\env('DEBUG_KIT', true), FILTER_VALIDATE_BOOLEAN)) {
    unset($plugins['DebugKit']);
}

return $plugins;
