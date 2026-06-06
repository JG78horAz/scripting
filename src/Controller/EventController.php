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
            'isOwner' => $details['isOwner'],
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
            $formData = $this->readEventFormData();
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

    public function edit(): void
    {
        if (!$this->authService->isLoggedIn()) {
            header('Location: index.php?action=login');
            exit;
        }

        $eventId = (int)($_GET['id'] ?? 0);
        $userId = $this->authService->getCurrentUserId();

        if ($eventId <= 0 || $userId === null) {
            $this->notFound();
            return;
        }

        $details = $this->eventService->getEventDetails($eventId, $userId);

        if ($details === null || !$details['isOwner']) {
            $this->notFound();
            return;
        }

        $error = null;
        $event = $details['event'];

        $formData = [
            'title' => $event['title'],
            'description' => $event['description'],
            'event_datetime' => date('Y-m-d\TH:i', strtotime($event['event_datetime'])),
            'location' => $event['location'],
            'category_id' => $event['category_id'],
            'max_participants' => $event['max_participants'] ?? '',
        ];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $formData = $this->readEventFormData();
            $result = $this->eventService->updateEvent($eventId, $formData, $userId);

            if ($result['success']) {
                header('Location: index.php?action=event_detail&id=' . $eventId);
                exit;
            }

            $error = $result['message'];
        }

        View::render('events_form', [
            'title' => 'Veranstaltung bearbeiten',
            'error' => $error,
            'event' => $formData,
            'categories' => $this->eventService->getCategories(),
            'formAction' => 'index.php?action=event_edit&id=' . $eventId,
            'buttonText' => 'Änderungen speichern',
        ]);
    }

    public function delete(): void
    {
        if (!$this->authService->isLoggedIn()) {
            header('Location: index.php?action=login');
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->notFound();
            return;
        }

        $eventId = (int)($_POST['event_id'] ?? 0);
        $userId = $this->authService->getCurrentUserId();

        if ($eventId <= 0 || $userId === null) {
            $this->notFound();
            return;
        }

        $this->eventService->deleteEvent($eventId, $userId);

        header('Location: index.php?action=events');
        exit;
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

    public function search(): void
    {
        $query = $_GET['q'] ?? '';
        $categoryId = isset($_GET['category_id']) ? (int)$_GET['category_id'] : null;

        View::render('events_search', [
            'title' => 'Veranstaltungen suchen',
            'events' => $this->eventService->searchEvents($query, $categoryId),
            'categories' => $this->eventService->getCategories(),
            'query' => $query,
            'selectedCategoryId' => $categoryId,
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

    private function readEventFormData(): array
    {
        return [
            'title' => $_POST['title'] ?? '',
            'description' => $_POST['description'] ?? '',
            'event_datetime' => $_POST['event_datetime'] ?? '',
            'location' => $_POST['location'] ?? '',
            'category_id' => $_POST['category_id'] ?? '',
            'max_participants' => $_POST['max_participants'] ?? '',
        ];
    }
}