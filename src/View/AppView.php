<?php
declare(strict_types=1);

namespace App\View;

use Cake\View\View;

/**
 * View padrão do app.
 */
class AppView extends View
{
    public function initialize(): void
    {
        $this->addHelper('Form', ['templates' => 'form_templates']);
        $this->addHelper('Fmt');
    }
}
