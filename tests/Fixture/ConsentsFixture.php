<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

class ConsentsFixture extends TestFixture
{
    public function init(): void
    {
        $this->records = [
            ['id' => 1, 'tenant_id' => 2, 'client_id' => 3, 'user_id' => 3, 'signer_name' => 'Bruna do B', 'term_text' => 'Termo', 'signature_file' => 'cccccccccccccccccccccccccccccccc.png', 'signature_hash' => str_repeat('a', 64), 'signed_at' => '2026-01-03 10:00:00', 'ip' => '127.0.0.1', 'user_agent' => 'test', 'created' => '2026-01-03 10:00:00'],
        ];
        parent::init();
    }
}
