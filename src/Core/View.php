<?php

namespace App\Core;

class View
{
    public static function render(string $template, array $data = []): void
    {
        extract($data);

        $viewFile = __DIR__ . '/../View/' . $template . '.php';

        if (!file_exists($viewFile)) {
            throw new \RuntimeException('View nicht gefunden.');
        }

        require __DIR__ . '/../View/layout.php';
    }
}