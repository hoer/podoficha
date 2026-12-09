<?php
/*
 * Podoficha — configuração de PRODUÇÃO (Hostinger).
 * Sem segredos aqui: tudo vem de config/.env (enviado à parte, fora do pacote de deploy).
 * Se o .env faltar, o debug fica DESLIGADO e o banco simplesmente não conecta.
 */
use function Cake\Core\env;

return [
    'debug' => filter_var(env('DEBUG', false), FILTER_VALIDATE_BOOLEAN),
    // Domínio temporário da Hostinger (além de APP_FULL_BASE_URL=https://podoficha.com.br).
    // APP_ALLOWED_HOSTS no .env privado, se definido, substitui este valor.
    'App' => [
        'allowedHosts' => env('APP_ALLOWED_HOSTS', 'sterling-seashell-camel-37.hostingersite.com'),
    ],
    'Security' => [
        'salt' => env('SECURITY_SALT'),
    ],
    'Datasources' => [
        'default' => [
            'host' => env('DB_HOST', 'localhost'),
            'username' => env('DB_USER', ''),
            'password' => env('DB_PASS', ''),
            'database' => env('DB_NAME', ''),
            'encoding' => 'utf8mb4',
            'timezone' => 'UTC',
            'url' => env('DATABASE_URL', null),
        ],
    ],
    'EmailTransport' => [
        'default' => [
            'url' => env('EMAIL_TRANSPORT_DEFAULT_URL', null),
        ],
    ],
];
