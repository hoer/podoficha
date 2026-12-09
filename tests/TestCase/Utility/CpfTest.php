<?php
declare(strict_types=1);

namespace App\Test\TestCase\Utility;

use App\Utility\Cpf;
use Cake\TestSuite\TestCase;

class CpfTest extends TestCase
{
    public function testValidation(): void
    {
        $this->assertTrue(Cpf::isValid('529.982.247-25'));
        $this->assertTrue(Cpf::isValid('52998224725'));
        $this->assertFalse(Cpf::isValid('111.111.111-11'));
        $this->assertFalse(Cpf::isValid('529.982.247-24'));
        $this->assertFalse(Cpf::isValid('123'));
        $this->assertSame('529.982.247-25', Cpf::format('52998224725'));
    }
}
