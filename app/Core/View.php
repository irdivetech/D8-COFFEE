<?php

namespace App\Core;

class View
{
    public static function render(string $viewPath, array $data = [], string $layout = 'main'): void
    {
        extract($data);

        // Capture view content
        ob_start();
        $file = __DIR__ . '/../Views/' . str_replace('.', '/', $viewPath) . '.php';
        if (!file_exists($file)) {
            throw new \Exception("View file not found: " . $file);
        }
        require $file;
        $content = ob_get_clean();

        // If no layout requested, output content directly
        if (!$layout) {
            echo $content;
            return;
        }

        // Render inside layout
        $layoutFile = __DIR__ . '/../Views/layouts/' . $layout . '.php';
        if (!file_exists($layoutFile)) {
            throw new \Exception("Layout file not found: " . $layoutFile);
        }
        require $layoutFile;
    }

    public static function component(string $name, array $props = []): void
    {
        extract($props);
        $file = __DIR__ . '/../Views/components/' . $name . '.php';
        if (file_exists($file)) {
            require $file;
        } else {
            echo "<!-- Component {$name} not found -->";
        }
    }
}
