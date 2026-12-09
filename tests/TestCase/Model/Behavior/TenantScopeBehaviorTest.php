<?php
declare(strict_types=1);

namespace App\Test\TestCase\Model\Behavior;

use App\Tenant\TenantContext;
use App\Tenant\TenantViolationException;
use Cake\Datasource\Exception\RecordNotFoundException;
use Cake\TestSuite\TestCase;

/**
 * Prova que o isolamento multi-tenant funciona na camada de dados.
 */
class TenantScopeBehaviorTest extends TestCase
{
    protected array $fixtures = [
        'app.Tenants', 'app.Users', 'app.Clients', 'app.Anamneses', 'app.Appointments', 'app.Photos', 'app.Consents',
    ];

    protected function tearDown(): void
    {
        TenantContext::clear();
        parent::tearDown();
    }

    public function testFindIsScopedToCurrentTenant(): void
    {
        $clients = $this->fetchTable('Clients');
        TenantContext::set(1);
        $this->assertEqualsCanonicalizing([1, 2], $clients->find()->all()->extract('id')->toList());
        TenantContext::set(2);
        $this->assertEqualsCanonicalizing([3, 4], $clients->find()->all()->extract('id')->toList());
    }

    public function testNoTenantMeansNoData(): void
    {
        TenantContext::clear();
        $this->assertSame(0, $this->fetchTable('Clients')->find()->count());
        $this->assertSame(0, $this->fetchTable('Anamneses')->find()->count());
        $this->assertSame(0, $this->fetchTable('Photos')->find()->count());
    }

    public function testSkipTenantIsExplicit(): void
    {
        TenantContext::clear();
        $this->assertSame(4, $this->fetchTable('Clients')->find('all', skipTenant: true)->count());
    }

    public function testGetOtherTenantRecordThrowsNotFound(): void
    {
        TenantContext::set(1);
        $this->expectException(RecordNotFoundException::class);
        $this->fetchTable('Clients')->get(3);
    }

    public function testEveryTenantTableIsScoped(): void
    {
        TenantContext::set(1);
        foreach (['Anamneses' => 2, 'Appointments' => 2, 'Photos' => 2, 'Consents' => 1] as $table => $otherId) {
            $this->assertFalse($this->fetchTable($table)->exists(['id' => $otherId]), "$table vazou dados do tenant 2");
        }
    }

    public function testSearchFinderDoesNotLeak(): void
    {
        TenantContext::set(1);
        $names = $this->fetchTable('Clients')->find('search', q: 'Alice')->all()->extract('name')->toList();
        $this->assertSame(['Alice do A'], $names);

        $byPhone = $this->fetchTable('Clients')->find('search', q: '91111')->all()->extract('id')->toList();
        $this->assertSame([1], $byPhone);
    }

    public function testContainDoesNotLeak(): void
    {
        TenantContext::set(1);
        $client = $this->fetchTable('Clients')->get(1, contain: ['Anamneses', 'Appointments', 'Photos', 'Consents']);
        foreach (['anamneses', 'appointments', 'photos', 'consents'] as $assoc) {
            foreach ($client->get($assoc) as $row) {
                $this->assertSame(1, $row->tenant_id);
            }
        }
    }

    public function testNewRecordGetsTenantFromContextAndIgnoresFormValue(): void
    {
        TenantContext::set(1);
        $clients = $this->fetchTable('Clients');
        $client = $clients->newEntity(['name' => 'Novo', 'tenant_id' => 2]);
        $this->assertNotFalse($clients->save($client));
        $this->assertSame(1, $clients->get($client->id)->tenant_id);
    }

    public function testCannotCreateRecordForOtherTenant(): void
    {
        TenantContext::set(1);
        $clients = $this->fetchTable('Clients');
        $client = $clients->newEntity(['name' => 'Forjado']);
        $client->tenant_id = 2;
        $this->expectException(TenantViolationException::class);
        $clients->save($client);
    }

    public function testCannotMoveRecordToOtherTenant(): void
    {
        TenantContext::set(1);
        $clients = $this->fetchTable('Clients');
        $client = $clients->get(1);
        $client->tenant_id = 2;
        $this->expectException(TenantViolationException::class);
        $clients->save($client);
    }

    public function testCannotWriteWithoutTenant(): void
    {
        TenantContext::clear();
        $clients = $this->fetchTable('Clients');
        $this->expectException(TenantViolationException::class);
        $clients->save($clients->newEntity(['name' => 'Sem tenant']));
    }

    public function testCannotDeleteOtherTenantEntity(): void
    {
        TenantContext::clear();
        $other = $this->fetchTable('Clients')->find('all', skipTenant: true)->where(['id' => 3])->firstOrFail();
        TenantContext::set(1);
        $this->expectException(TenantViolationException::class);
        $this->fetchTable('Clients')->delete($other);
    }

    public function testCannotAttachAnamnesisToOtherTenantClient(): void
    {
        TenantContext::set(1);
        $table = $this->fetchTable('Anamneses');
        $anamnesis = $table->newEntity(['client_id' => 3, 'answers' => [], 'status' => 'rascunho']);
        $this->assertFalse($table->save($anamnesis));
        $this->assertArrayHasKey('client_id', $anamnesis->getErrors());
    }

    public function testCannotAttachAppointmentToOtherTenantClient(): void
    {
        TenantContext::set(1);
        $table = $this->fetchTable('Appointments');
        $appointment = $table->newEntity(['client_id' => 3, 'date' => '2026-01-01', 'procedure_name' => 'X']);
        $this->assertFalse($table->save($appointment));
    }

    public function testRunAsRestoresPreviousTenant(): void
    {
        TenantContext::set(1);
        $count = TenantContext::runAs(2, fn() => $this->fetchTable('Clients')->find()->where(['name LIKE' => '%B%'])->count());
        $this->assertSame(2, $count);
        $this->assertSame(1, TenantContext::get());
    }
}
