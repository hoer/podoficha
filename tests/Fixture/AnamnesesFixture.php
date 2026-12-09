<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

class AnamnesesFixture extends TestFixture
{
    public function init(): void
    {
        $this->records = [
            ['id' => 1, 'tenant_id' => 1, 'client_id' => 1, 'user_id' => 2, 'template' => 'podologia_v1', 'answers' => ['queixa_principal' => 'Unha A', 'diabetes' => 'sim'], 'status' => 'concluida', 'completed' => '2026-01-02 10:00:00', 'created' => '2026-01-02 10:00:00', 'modified' => '2026-01-02 10:00:00'],
            ['id' => 2, 'tenant_id' => 2, 'client_id' => 3, 'user_id' => 3, 'template' => 'podologia_v1', 'answers' => ['queixa_principal' => 'Segredo do B'], 'status' => 'concluida', 'completed' => '2026-01-02 10:00:00', 'created' => '2026-01-02 10:00:00', 'modified' => '2026-01-02 10:00:00'],
        ];
        parent::init();
    }
}
