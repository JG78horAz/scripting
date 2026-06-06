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

    public function createEvent(array $input, int $creatorId): array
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

        $this->eventRepository->create([
            'title' => $title,
            'description' => $description,
            'event_datetime' => date('Y-m-d H:i:s', $timestamp),
            'location' => $location,
            'category_id' => $categoryId,
            'creator_id' => $creatorId,
            'max_participants' => $maxParticipants,
        ]);

        return ['success' => true, 'message' => 'Veranstaltung wurde erstellt.'];
    }
}
