<?php
declare(strict_types=1);

namespace App\Test\TestCase\Anamnesis;

use App\Anamnesis\Template;
use Cake\TestSuite\TestCase;

class TemplateTest extends TestCase
{
    public function testStepsHaveUniqueFieldNames(): void
    {
        $names = [];
        foreach (Template::steps() as $step) {
            foreach ($step['fields'] as $f) {
                $this->assertNotContains($f['name'], $names);
                $names[] = $f['name'];
            }
        }
        $this->assertContains('diabetes', $names);
        $this->assertContains('unhas', $names);
        $this->assertContains('tipo_pisada', $names);
    }

    public function testSanitizeKeepsOnlyKnownValues(): void
    {
        $step = Template::step(2);
        $out = Template::sanitize($step, [
            'diabetes' => 'sim',
            'diabetes_detalhe' => 'Tipo 2',
            'hipertensao' => 'talvez',
            'campo_inventado' => 'x',
        ]);
        $this->assertSame('sim', $out['diabetes']);
        $this->assertSame('Tipo 2', $out['diabetes_detalhe']);
        $this->assertNull($out['hipertensao']);
        $this->assertArrayNotHasKey('campo_inventado', $out);
    }

    public function testDetailClearedWhenAnswerIsNo(): void
    {
        $out = Template::sanitize(Template::step(3), ['alergias' => 'nao', 'alergias_detalhe' => 'Dipirona']);
        $this->assertSame('', $out['alergias_detalhe']);
    }

    public function testSidesSanitize(): void
    {
        $out = Template::sanitize(Template::step(5), ['unhas' => [
            'onicomicose' => ['E', 'D', 'X'],
            'inventada' => ['E'],
            'onicocriptose' => 'E',
        ]]);
        $this->assertSame(['onicomicose' => ['E', 'D']], $out['unhas']);
    }

    public function testAlertsAndSummary(): void
    {
        $answers = ['diabetes' => 'sim', 'diabetes_detalhe' => 'Tipo 1', 'marcapasso' => 'sim', 'unhas' => ['onicomicose' => ['E', 'D']]];
        $this->assertSame(['Diabetes: Tipo 1', 'Marcapasso'], Template::alerts($answers));
        $summary = Template::summary($answers);
        $this->assertCount(Template::count(), $summary);
        $flat = json_encode($summary, JSON_UNESCAPED_UNICODE);
        $this->assertStringContainsString('Os dois pés', (string)$flat);
    }
}
