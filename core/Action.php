<?php

namespace Core;

class Action
{
    protected $view;
    protected string $layout = 'default';

    public function __construct()
    {
        $this->view = new \stdClass();
    }

    protected function render(string $view, array $data = [], ?string $layout = null)
    {
        extract($data);

        // Se o controller definiu layout = 'none', respeita isso
        $layoutToUse = $layout ?? $this->layout;

        $viewFile   = __DIR__ . '/../app/Views/' . $view . '.phtml';
        $layoutFile = __DIR__ . '/../app/Views/layouts/' . $layoutToUse . '.phtml';

        if (!file_exists($viewFile)) {
            echo "⚠️ View '{$view}' não encontrada em {$viewFile}!";
            return;
        }

        // sem layout → renderiza apenas a view
        if ($layoutToUse === 'none') {
            include $viewFile;
            return;
        }

        // layout não encontrado → mostra view pura
        if (!file_exists($layoutFile)) {
            echo "⚠️ Layout '{$layoutToUse}' não encontrado em {$layoutFile}!";
            include $viewFile;
            return;
        }

        ob_start();
        include $viewFile;
        $content = ob_get_clean();

        include $layoutFile;
    }
}
