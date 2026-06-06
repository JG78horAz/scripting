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

    public function detail(): void
    {
        $eventId = (int)($_GET['id'] ?? 0);

        if ($eventId <= 0) {
            $this->notFound();
            return;
        }

        $details = $this->eventService->getEventDetails(
            $eventId,
            $this->authService->getCurrentUserId()
        );

        if ($details === null) {
            $this->notFound();
            return;
        }

        View::render('events_detail', [
            'title' => $details['event']['title'],
            'event' => $details['event'],
            'participants' => $details['participants'],
            'isParticipant' => $details['isParticipant'],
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

            $userId = $this->authService->getCurrentUserId();

            if ($userId === null) {
                header('Location: index.php?action=login');
                exit;
            }

            $result = $this->eventService->createEvent($formData, $userId);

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

    public function join(): void
    {
        if (!$this->authService->isLoggedIn()) {
            header('Location: index.php?action=login');
            exit;
        }

        $eventId = (int)($_POST['event_id'] ?? 0);
        $userId = $this->authService->getCurrentUserId();

        if ($eventId > 0 && $userId !== null) {
            $this->eventService->joinEvent($eventId, $userId);
        }

        header('Location: index.php?action=event_detail&id=' . $eventId);
        exit;
    }

    public function leave(): void
    {
        if (!$this->authService->isLoggedIn()) {
            header('Location: index.php?action=login');
            exit;
        }

        $eventId = (int)($_POST['event_id'] ?? 0);
        $userId = $this->authService->getCurrentUserId();

        if ($eventId > 0 && $userId !== null) {
            $this->eventService->leaveEvent($eventId, $userId);
        }

        header('Location: index.php?action=event_detail&id=' . $eventId);
        exit;
    }

    public function myEvents(): void
    {
        if (!$this->authService->isLoggedIn()) {
            header('Location: index.php?action=login');
            exit;
        }

        $userId = $this->authService->getCurrentUserId();

        if ($userId === null) {
            header('Location: index.php?action=login');
            exit;
        }

        $events = $this->eventService->getMyEvents($userId);

        View::render('events_my', [
            'title' => 'Meine Veranstaltungen',
            'createdEvents' => $events['createdEvents'],
            'joinedEvents' => $events['joinedEvents'],
        ]);
    }

    public function notFound(): void
    {
        http_response_code(404);

        View::render('home', [
            'title' => 'Nicht gefunden',
            'message' => 'Die angeforderte Seite wurde nicht gefunden.',
        ]);
    }
}