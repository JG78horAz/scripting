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

use App\Controller\AuthController;
use App\Core\Database;
use App\Core\Session;
use App\Core\View;
use App\Repository\UserRepository;
use App\Service\AuthService;

$config = require __DIR__ . '/../config/config.php';

try {
    $database = new Database($config['db']);
    $pdo = $database->getConnection();

    $session = new Session();

    $userRepository = new UserRepository($pdo);
    $authService = new AuthService($userRepository, $session);
    $authController = new AuthController($authService);

    $action = $_GET['action'] ?? 'home';

    match ($action) {
        'login' => $authController->login(),
        'register' => $authController->register(),
        'logout' => $authController->logout(),

        default => View::render('home', [
            'title' => 'Veranstaltungsportal',
            'message' => 'Projekt wurde erfolgreich eingerichtet.',
            'currentUser' => $authService->getCurrentUser(),
        ]),
    };
} catch (Throwable $e) {
    http_response_code(500);
    echo '<h1>Fehler</h1>';
    echo '<p>Die Anwendung konnte nicht gestartet werden.</p>';
}