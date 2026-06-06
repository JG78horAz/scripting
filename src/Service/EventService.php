<?php

namespace App\Service;

use App\Repository\CategoryRepository;
use App\Repository\EventRepository;

class EventService
{
    public function __construct(
        private EventRepository $eventRepository,
        private CategoryRepository $categoryRepository
    ) {
    }

    public function getUpcomingEvents(): array
    {
        return $this->eventRepository->findUpcoming();
    }

    public function getCategories(): array
    {
        return $this->categoryRepository->findAll();
    }

    public function getEventDetails(int $eventId, ?int $currentUserId): ?array
    {
        $event = $this->eventRepository->findById($eventId);

        if ($event === null) {
            return null;
        }

        return [
            'event' => $event,
            'participants' => $this->eventRepository->getParticipants($eventId),
            'isParticipant' => $currentUserId !== null
                && $this->eventRepository->isParticipant($eventId, $currentUserId),
            'isOwner' => $currentUserId !== null
                && (int)$event['creator_id'] === $currentUserId,
        ];
    }

    public function createEvent(array $input, int $creatorId): array
    {
        $validation = $this->validateEventInput($input);

        if (!$validation['success']) {
            return $validation;
        }

        $this->eventRepository->create([
            'title' => $validation['data']['title'],
            'description' => $validation['data']['description'],
            'event_datetime' => $validation['data']['event_datetime'],
            'location' => $validation['data']['location'],
            'category_id' => $validation['data']['category_id'],
            'creator_id' => $creatorId,
            'max_participants' => $validation['data']['max_participants'],
        ]);

        return ['success' => true, 'message' => 'Veranstaltung wurde erstellt.'];
    }

    public function updateEvent(int $eventId, array $input, int $userId): array
    {
        $event = $this->eventRepository->findById($eventId);

        if ($event === null) {
            return ['success' => false, 'message' => 'Veranstaltung wurde nicht gefunden.'];
        }

        if ((int)$event['creator_id'] !== $userId) {
            return ['success' => false, 'message' => 'Du darfst diese Veranstaltung nicht bearbeiten.'];
        }

        $validation = $this->validateEventInput($input);

        if (!$validation['success']) {
            return $validation;
        }

        $this->eventRepository->update($eventId, [
            'title' => $validation['data']['title'],
            'description' => $validation['data']['description'],
            'event_datetime' => $validation['data']['event_datetime'],
            'location' => $validation['data']['location'],
            'category_id' => $validation['data']['category_id'],
            'max_participants' => $validation['data']['max_participants'],
        ]);

        return ['success' => true, 'message' => 'Veranstaltung wurde gespeichert.'];
    }

    public function deleteEvent(int $eventId, int $userId): array
    {
        $event = $this->eventRepository->findById($eventId);

        if ($event === null) {
            return ['success' => false, 'message' => 'Veranstaltung wurde nicht gefunden.'];
        }

        if ((int)$event['creator_id'] !== $userId) {
            return ['success' => false, 'message' => 'Du darfst diese Veranstaltung nicht löschen.'];
        }

        $this->eventRepository->delete($eventId);

        return ['success' => true, 'message' => 'Veranstaltung wurde gelöscht.'];
    }

    public function joinEvent(int $eventId, int $userId): array
    {
        $event = $this->eventRepository->findById($eventId);

        if ($event === null) {
            return ['success' => false, 'message' => 'Veranstaltung wurde nicht gefunden.'];
        }

        if ($this->eventRepository->isParticipant($eventId, $userId)) {
            return ['success' => true, 'message' => 'Du bist bereits angemeldet.'];
        }

        if (
            $event['max_participants'] !== null
            && (int)$event['participant_count'] >= (int)$event['max_participants']
        ) {
            return ['success' => false, 'message' => 'Die maximale Teilnehmerzahl ist bereits erreicht.'];
        }

        $this->eventRepository->addParticipant($eventId, $userId);

        return ['success' => true, 'message' => 'Teilnahme wurde gespeichert.'];
    }

    public function leaveEvent(int $eventId, int $userId): void
    {
        $this->eventRepository->removeParticipant($eventId, $userId);
    }

    public function getMyEvents(int $userId): array
    {
        return [
            'createdEvents' => $this->eventRepository->findCreatedByUser($userId),
            'joinedEvents' => $this->eventRepository->findJoinedByUser($userId),
        ];
    }

    public function searchEvents(?string $query, ?int $categoryId): array
    {
        $query = trim((string)$query);

        if ($query === '') {
            $query = null;
        }

        if ($categoryId !== null && $categoryId <= 0) {
            $categoryId = null;
        }

        return $this->eventRepository->search($query, $categoryId);
    }

    private function validateEventInput(array $input): array
    {
        $title = trim($input['title'] ?? '');
        $description = trim($input['description'] ?? '');
        $eventDatetime = trim($input['event_datetime'] ?? '');
        $location = trim($input['location'] ?? '');
        $categoryId = (int)($input['category_id'] ?? 0);
        $maxParticipantsInput = trim($input['max_participants'] ?? '');

        if ($title === '') {
            return ['success' => false, 'message' => 'Der Titel darf nicht leer sein.'];
        }

        if ($description === '') {
            return ['success' => false, 'message' => 'Die Beschreibung darf nicht leer sein.'];
        }

        if ($eventDatetime === '') {
            return ['success' => false, 'message' => 'Datum und Uhrzeit müssen angegeben werden.'];
        }

        $timestamp = strtotime($eventDatetime);

        if ($timestamp === false || $timestamp <= time()) {
            return ['success' => false, 'message' => 'Das Datum muss in der Zukunft liegen.'];
        }

        if ($location === '') {
            return ['success' => false, 'message' => 'Der Ort darf nicht leer sein.'];
        }

        if (!$this->categoryRepository->exists($categoryId)) {
            return ['success' => false, 'message' => 'Die gewählte Kategorie ist ungültig.'];
        }

        $maxParticipants = null;

        if ($maxParticipantsInput !== '') {
            $maxParticipants = (int)$maxParticipantsInput;

            if ($maxParticipants <= 0) {
                return [
                    'success' => false,
                    'message' => 'Die maximale Teilnehmerzahl muss leer oder eine positive Zahl sein.',
                ];
            }
        }

        return [
            'success' => true,
            'data' => [
                'title' => $title,
                'description' => $description,
                'event_datetime' => date('Y-m-d H:i:s', $timestamp),
                'location' => $location,
                'category_id' => $categoryId,
                'max_participants' => $maxParticipants,
            ],
        ];
    }
}