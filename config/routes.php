<?php
declare(strict_types=1);

use Cake\Routing\Route\DashedRoute;
use Cake\Routing\RouteBuilder;

/*
 * Rotas do Podoficha
 *
 * /            -> formulário de login (sem landing page por enquanto)
 * /sair        -> logout
 * /dashboard   -> painel do super admin (prefixo Admin)
 * /anamnese    -> painel da podóloga (prefixo Anamnese)
 */
return function (RouteBuilder $routes): void {
    $routes->setRouteClass(DashedRoute::class);

    $routes->scope('/', function (RouteBuilder $builder): void {
        $builder->connect('/', ['controller' => 'Users', 'action' => 'login']);
        $builder->connect('/sair', ['controller' => 'Users', 'action' => 'logout']);
    });

    $routes->prefix('Admin', ['path' => '/dashboard'], function (RouteBuilder $builder): void {
        $builder->connect('/', ['controller' => 'Dashboard', 'action' => 'index']);
        $builder->connect('/consultorios', ['controller' => 'Tenants', 'action' => 'index']);
        $builder->connect('/consultorios/novo', ['controller' => 'Tenants', 'action' => 'add']);
        $builder->connect('/consultorios/{id}', ['controller' => 'Tenants', 'action' => 'view'], ['pass' => ['id'], 'id' => '\d+']);
        $builder->connect('/consultorios/{id}/editar', ['controller' => 'Tenants', 'action' => 'edit'], ['pass' => ['id'], 'id' => '\d+']);
        $builder->connect('/consultorios/{id}/ativar', ['controller' => 'Tenants', 'action' => 'toggle'], ['pass' => ['id'], 'id' => '\d+']);
        $builder->connect('/usuarios', ['controller' => 'Users', 'action' => 'index']);
        $builder->connect('/usuarios/novo/*', ['controller' => 'Users', 'action' => 'add']);
        $builder->connect('/usuarios/{id}/editar', ['controller' => 'Users', 'action' => 'edit'], ['pass' => ['id'], 'id' => '\d+']);
        $builder->connect('/usuarios/{id}/ativar', ['controller' => 'Users', 'action' => 'toggle'], ['pass' => ['id'], 'id' => '\d+']);
        $builder->connect('/usuarios/{id}/senha', ['controller' => 'Users', 'action' => 'resetPassword'], ['pass' => ['id'], 'id' => '\d+']);
    });

    $routes->prefix('Anamnese', ['path' => '/anamnese'], function (RouteBuilder $builder): void {
        $id = ['pass' => ['id'], 'id' => '\d+'];
        $builder->connect('/', ['controller' => 'Dashboard', 'action' => 'index']);
        $builder->connect('/minha-conta', ['controller' => 'Account', 'action' => 'index']);

        $builder->connect('/clientes', ['controller' => 'Clients', 'action' => 'index']);
        $builder->connect('/clientes/novo', ['controller' => 'Clients', 'action' => 'add']);
        $builder->connect('/clientes/{id}', ['controller' => 'Clients', 'action' => 'view'], $id);
        $builder->connect('/clientes/{id}/editar', ['controller' => 'Clients', 'action' => 'edit'], $id);
        $builder->connect('/clientes/{id}/apagar', ['controller' => 'Clients', 'action' => 'delete'], $id);

        $builder->connect('/clientes/{id}/nova-ficha', ['controller' => 'Anamneses', 'action' => 'add'], $id);
        $builder->connect('/fichas/{id}', ['controller' => 'Anamneses', 'action' => 'view'], $id);
        $builder->connect('/fichas/{id}/etapa/{number}', ['controller' => 'Anamneses', 'action' => 'step'], ['pass' => ['id', 'number'], 'id' => '\d+', 'number' => '\d+']);
        $builder->connect('/fichas/{id}/imprimir', ['controller' => 'Anamneses', 'action' => 'print'], $id);
        $builder->connect('/fichas/{id}/apagar', ['controller' => 'Anamneses', 'action' => 'delete'], $id);

        $builder->connect('/clientes/{id}/novo-atendimento', ['controller' => 'Appointments', 'action' => 'add'], $id);
        $builder->connect('/atendimentos/{id}/editar', ['controller' => 'Appointments', 'action' => 'edit'], $id);
        $builder->connect('/atendimentos/{id}/apagar', ['controller' => 'Appointments', 'action' => 'delete'], $id);

        $builder->connect('/clientes/{id}/fotos/nova', ['controller' => 'Photos', 'action' => 'add'], $id);
        $builder->connect('/fotos/{id}', ['controller' => 'Photos', 'action' => 'view'], $id);
        $builder->connect('/fotos/{id}/arquivo', ['controller' => 'Photos', 'action' => 'file'], $id);
        $builder->connect('/fotos/{id}/apagar', ['controller' => 'Photos', 'action' => 'delete'], $id);

        $builder->connect('/clientes/{id}/termo', ['controller' => 'Consents', 'action' => 'add'], $id);
        $builder->connect('/termos/{id}', ['controller' => 'Consents', 'action' => 'view'], $id);
        $builder->connect('/termos/{id}/assinatura', ['controller' => 'Consents', 'action' => 'signature'], $id);
    });
};
