<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

class PhotosFixture extends TestFixture
{
    public function init(): void
    {
        $this->records = [
            ['id' => 1, 'tenant_id' => 1, 'client_id' => 1, 'anamnesis_id' => null, 'appointment_id' => null, 'foot' => 'direito', 'caption' => null, 'filename' => 'aaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaa.jpg', 'mime' => 'image/jpeg', 'size' => 10, 'created' => '2026-01-03 10:00:00'],
            ['id' => 2, 'tenant_id' => 2, 'client_id' => 3, 'anamnesis_id' => null, 'appointment_id' => null, 'foot' => 'direito', 'caption' => null, 'filename' => 'bbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbb.jpg', 'mime' => 'image/jpeg', 'size' => 10, 'created' => '2026-01-03 10:00:00'],
        ];
        parent::init();
    }
}
