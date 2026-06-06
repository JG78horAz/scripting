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
use App\Controller\EventController;
use App\Core\Database;
use App\Core\Session;
use App\Repository\CategoryRepository;
use App\Repository\EventRepository;
use App\Repository\UserRepository;
use App\Service\AuthService;
use App\Service\EventService;

$config = require __DIR__ . '/../config/config.php';

try {
    $database = new Database($config['db']);
    $pdo = $database->getConnection();

    $session = new Session();

    $userRepository = new UserRepository($pdo);
    $categoryRepository = new CategoryRepository($pdo);
    $eventRepository = new EventRepository($pdo);

    $authService = new AuthService($userRepository, $session);
    $eventService = new EventService($eventRepository, $categoryRepository);

    $authController = new AuthController($authService);
    $eventController = new EventController($eventService, $authService);

    $action = $_GET['action'] ?? 'events';

    match ($action) {
        'events' => $eventController->index(),
        'event_detail' => $eventController->detail(),
        'event_create' => $eventController->create(),
        'event_edit' => $eventController->edit(),
        'event_delete' => $eventController->delete(),
        'event_join' => $eventController->join(),
        'event_leave' => $eventController->leave(),
        'my_events' => $eventController->myEvents(),
        'search' => $eventController->search(),

        'login' => $authController->login(),
        'register' => $authController->register(),
        'logout' => $authController->logout(),

        default => $eventController->notFound(),
    };
} catch (Throwable $e) {
    http_response_code(500);
    echo '<h1>Fehler</h1>';
    echo '<p>Die Anwendung konnte nicht gestartet werden.</p>';
}