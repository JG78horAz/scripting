<?php

namespace App\Controller;

use App\Core\View;
use App\Service\AuthService;
use App\Service\EventService;

class EventController
{
    public function __construct(
        private EventService $eventService,
        private AuthService $authService
    ) {
    }

    public function index(): void
    {
        View::render('events_index', [
            'title' => 'Veranstaltungen',
            'events' => $this->eventService->getUpcomingEvents(),
            'currentUser' => $this->authService->getCurrentUser(),
        ]);
    }

    public function create(): void
    {
        if (!$this->authService->isLoggedIn()) {
            header('Location: index.php?action=login');
            exit;
        }

        $error = null;

        $formData = [
            'title' => '',
            'description' => '',
            'event_datetime' => '',
            'location' => '',
            'category_id' => '',
            'max_participants' => '',
        ];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $formData = [
                'title' => $_POST['title'] ?? '',
                'description' => $_POST['description'] ?? '',
                'event_datetime' => $_POST['event_datetime'] ?? '',
                'location' => $_POST['location'] ?? '',
                'category_id' => $_POST['category_id'] ?? '',
                'max_participants' => $_POST['max_participants'] ?? '',
            ];

            $result = $this->eventService->createEvent(
                $formData,
                $this->authService->getCurrentUserId()
            );

            if ($result['success']) {
                header('Location: index.php?action=events');
                exit;
            }

            $error = $result['message'];
        }

        View::render('events_form', [
            'title' => 'Neue Veranstaltung',
            'error' => $error,
            'event' => $formData,
            'categories' => $this->eventService->getCategories(),
            'formAction' => 'index.php?action=event_create',
            'buttonText' => 'Veranstaltung erstellen',
        ]);
    }
}