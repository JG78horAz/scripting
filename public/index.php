<?php

declare(strict_types=1);

session_start();

spl_autoload_register(function (string $class): void {
    $prefix = 'App\\';
    $baseDir = __DIR__ . '/../src/';

    if (str_starts_with($class, $prefix)) {
        $relativeClass = substr($class, strlen($prefix));
        $file = $baseDir . str_replace('\\', '/', $relativeClass) . '.php';

        if (file_exists($file)) {
            require $file;
        }
    }
});

use App\Core\Database;
use App\Core\View;

$config = require __DIR__ . '/../config/config.php';

try {
    $database = new Database($config['db']);
    $pdo = $database->getConnection();

    View::render('home', [
        'title' => 'Veranstaltungsportal',
        'message' => 'Projekt wurde erfolgreich eingerichtet.',
    ]);
} catch (Throwable $e) {
    http_response_code(500);
    echo '<h1>Fehler</h1>';
    echo '<p>Die Anwendung konnte nicht gestartet werden.</p>';
}