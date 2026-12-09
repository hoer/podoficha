<?php
declare(strict_types=1);

use Migrations\BaseMigration;

/**
 * Esquema inicial do Podoficha (multi-tenant).
 *
 * Toda tabela que pertence a um consultório (tenant) tem a coluna tenant_id.
 */
class InitialSchema extends BaseMigration
{
    public function change(): void
    {
        $this->table('tenants')
            ->addColumn('name', 'string', ['limit' => 150])
            ->addColumn('slug', 'string', ['limit' => 80])
            ->addColumn('email', 'string', ['limit' => 190, 'null' => true])
            ->addColumn('phone', 'string', ['limit' => 30, 'null' => true])
            ->addColumn('document', 'string', ['limit' => 30, 'null' => true, 'comment' => 'CPF/CNPJ do consultório'])
            ->addColumn('active', 'boolean', ['default' => true])
            ->addColumn('created', 'datetime', ['null' => true])
            ->addColumn('modified', 'datetime', ['null' => true])
            ->addIndex(['slug'], ['unique' => true])
            ->create();

        $this->table('users')
            ->addColumn('tenant_id', 'integer', ['null' => true, 'comment' => 'NULL para super admin'])
            ->addColumn('name', 'string', ['limit' => 150])
            ->addColumn('email', 'string', ['limit' => 190])
            ->addColumn('password', 'string', ['limit' => 255])
            ->addColumn('role', 'string', ['limit' => 20, 'default' => 'podologa'])
            ->addColumn('active', 'boolean', ['default' => true])
            ->addColumn('last_login', 'datetime', ['null' => true])
            ->addColumn('created', 'datetime', ['null' => true])
            ->addColumn('modified', 'datetime', ['null' => true])
            ->addIndex(['email'], ['unique' => true])
            ->addIndex(['tenant_id'])
            ->addForeignKey('tenant_id', 'tenants', 'id', ['delete' => 'RESTRICT', 'update' => 'CASCADE'])
            ->create();

        $this->table('clients')
            ->addColumn('tenant_id', 'integer', [])
            ->addColumn('name', 'string', ['limit' => 150])
            ->addColumn('phone', 'string', ['limit' => 30, 'null' => true])
            ->addColumn('birth_date', 'date', ['null' => true])
            ->addColumn('cpf', 'string', ['limit' => 14, 'null' => true])
            ->addColumn('address', 'string', ['limit' => 255, 'null' => true])
            ->addColumn('notes', 'text', ['null' => true])
            ->addColumn('created', 'datetime', ['null' => true])
            ->addColumn('modified', 'datetime', ['null' => true])
            ->addIndex(['tenant_id', 'name'])
            ->addIndex(['tenant_id', 'phone'])
            ->addIndex(['tenant_id', 'modified'])
            ->addForeignKey('tenant_id', 'tenants', 'id', ['delete' => 'RESTRICT', 'update' => 'CASCADE'])
            ->create();

        $this->table('anamneses')
            ->addColumn('tenant_id', 'integer', [])
            ->addColumn('client_id', 'integer', [])
            ->addColumn('user_id', 'integer', ['null' => true])
            ->addColumn('template', 'string', ['limit' => 50, 'default' => 'podologia_v1'])
            ->addColumn('answers', 'text', ['null' => true, 'limit' => 4294967295, 'comment' => 'Respostas em JSON'])
            ->addColumn('status', 'string', ['limit' => 20, 'default' => 'rascunho'])
            ->addColumn('completed', 'datetime', ['null' => true])
            ->addColumn('created', 'datetime', ['null' => true])
            ->addColumn('modified', 'datetime', ['null' => true])
            ->addIndex(['tenant_id', 'client_id'])
            ->addForeignKey('tenant_id', 'tenants', 'id', ['delete' => 'RESTRICT', 'update' => 'CASCADE'])
            ->addForeignKey('client_id', 'clients', 'id', ['delete' => 'CASCADE', 'update' => 'CASCADE'])
            ->addForeignKey('user_id', 'users', 'id', ['delete' => 'SET_NULL', 'update' => 'CASCADE'])
            ->create();

        $this->table('appointments')
            ->addColumn('tenant_id', 'integer', [])
            ->addColumn('client_id', 'integer', [])
            ->addColumn('user_id', 'integer', ['null' => true])
            ->addColumn('date', 'date')
            ->addColumn('procedure_name', 'string', ['limit' => 255])
            ->addColumn('notes', 'text', ['null' => true])
            ->addColumn('created', 'datetime', ['null' => true])
            ->addColumn('modified', 'datetime', ['null' => true])
            ->addIndex(['tenant_id', 'client_id', 'date'])
            ->addForeignKey('tenant_id', 'tenants', 'id', ['delete' => 'RESTRICT', 'update' => 'CASCADE'])
            ->addForeignKey('client_id', 'clients', 'id', ['delete' => 'CASCADE', 'update' => 'CASCADE'])
            ->addForeignKey('user_id', 'users', 'id', ['delete' => 'SET_NULL', 'update' => 'CASCADE'])
            ->create();

        $this->table('photos')
            ->addColumn('tenant_id', 'integer', [])
            ->addColumn('client_id', 'integer', [])
            ->addColumn('anamnesis_id', 'integer', ['null' => true])
            ->addColumn('appointment_id', 'integer', ['null' => true])
            ->addColumn('foot', 'string', ['limit' => 10, 'null' => true, 'comment' => 'esquerdo, direito, ambos'])
            ->addColumn('caption', 'string', ['limit' => 255, 'null' => true])
            ->addColumn('filename', 'string', ['limit' => 100])
            ->addColumn('mime', 'string', ['limit' => 50])
            ->addColumn('size', 'integer', ['signed' => false, 'default' => 0])
            ->addColumn('created', 'datetime', ['null' => true])
            ->addIndex(['tenant_id', 'client_id'])
            ->addIndex(['filename'], ['unique' => true])
            ->addForeignKey('tenant_id', 'tenants', 'id', ['delete' => 'RESTRICT', 'update' => 'CASCADE'])
            ->addForeignKey('client_id', 'clients', 'id', ['delete' => 'CASCADE', 'update' => 'CASCADE'])
            ->addForeignKey('anamnesis_id', 'anamneses', 'id', ['delete' => 'SET_NULL', 'update' => 'CASCADE'])
            ->addForeignKey('appointment_id', 'appointments', 'id', ['delete' => 'SET_NULL', 'update' => 'CASCADE'])
            ->create();

        $this->table('consents')
            ->addColumn('tenant_id', 'integer', [])
            ->addColumn('client_id', 'integer', [])
            ->addColumn('user_id', 'integer', ['null' => true])
            ->addColumn('signer_name', 'string', ['limit' => 150])
            ->addColumn('term_text', 'text')
            ->addColumn('signature_file', 'string', ['limit' => 100])
            ->addColumn('signature_hash', 'string', ['limit' => 64, 'comment' => 'SHA-256 do termo + assinatura'])
            ->addColumn('signed_at', 'datetime')
            ->addColumn('ip', 'string', ['limit' => 45, 'null' => true])
            ->addColumn('user_agent', 'string', ['limit' => 255, 'null' => true])
            ->addColumn('created', 'datetime', ['null' => true])
            ->addIndex(['tenant_id', 'client_id'])
            ->addForeignKey('tenant_id', 'tenants', 'id', ['delete' => 'RESTRICT', 'update' => 'CASCADE'])
            ->addForeignKey('client_id', 'clients', 'id', ['delete' => 'CASCADE', 'update' => 'CASCADE'])
            ->addForeignKey('user_id', 'users', 'id', ['delete' => 'SET_NULL', 'update' => 'CASCADE'])
            ->create();
    }
}
