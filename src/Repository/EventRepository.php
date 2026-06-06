<?php

namespace App\Repository;

use PDO;

class EventRepository
{
    public function __construct(private PDO $pdo)
    {
    }

    public function findUpcoming(): array
    {
        $sql = "
            SELECT 
                e.*,
                c.name AS category_name,
                u.username AS creator_name,
                (
                    SELECT COUNT(*)
                    FROM event_participants ep
                    WHERE ep.event_id = e.id
                ) AS participant_count
            FROM events e
            JOIN categories c ON c.id = e.category_id
            JOIN users u ON u.id = e.creator_id
            WHERE e.event_datetime > NOW()
            ORDER BY e.event_datetime ASC
        ";

        $stmt = $this->pdo->query($sql);
        return $stmt->fetchAll();
    }

    public function findById(int $id): ?array
    {
        $sql = "
            SELECT 
                e.*,
                c.name AS category_name,
                u.username AS creator_name,
                (
                    SELECT COUNT(*)
                    FROM event_participants ep
                    WHERE ep.event_id = e.id
                ) AS participant_count
            FROM events e
            JOIN categories c ON c.id = e.category_id
            JOIN users u ON u.id = e.creator_id
            WHERE e.id = ?
        ";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$id]);

        $event = $stmt->fetch();

        return $event ?: null;
    }

    public function create(array $data): int
    {
        $sql = "
            INSERT INTO events
                (title, description, event_datetime, location, category_id, creator_id, max_participants)
            VALUES
                (:title, :description, :event_datetime, :location, :category_id, :creator_id, :max_participants)
        ";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($data);

        return (int)$this->pdo->lastInsertId();
    }

    public function update(int $eventId, array $data): void
    {
        $sql = "
            UPDATE events
            SET
                title = :title,
                description = :description,
                event_datetime = :event_datetime,
                location = :location,
                category_id = :category_id,
                max_participants = :max_participants
            WHERE id = :id
        ";

        $data['id'] = $eventId;

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($data);
    }

    public function delete(int $eventId): void
    {
        $stmt = $this->pdo->prepare('DELETE FROM events WHERE id = ?');
        $stmt->execute([$eventId]);
    }

    public function getParticipants(int $eventId): array
    {
        $sql = "
            SELECT u.id, u.username
            FROM event_participants ep
            JOIN users u ON u.id = ep.user_id
            WHERE ep.event_id = ?
            ORDER BY u.username ASC
        ";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$eventId]);

        return $stmt->fetchAll();
    }

    public function isParticipant(int $eventId, int $userId): bool
    {
        $stmt = $this->pdo->prepare(
            'SELECT COUNT(*) FROM event_participants WHERE event_id = ? AND user_id = ?'
        );

        $stmt->execute([$eventId, $userId]);

        return (int)$stmt->fetchColumn() > 0;
    }

    public function addParticipant(int $eventId, int $userId): void
    {
        $stmt = $this->pdo->prepare(
            'INSERT IGNORE INTO event_participants (event_id, user_id) VALUES (?, ?)'
        );

        $stmt->execute([$eventId, $userId]);
    }

    public function removeParticipant(int $eventId, int $userId): void
    {
        $stmt = $this->pdo->prepare(
            'DELETE FROM event_participants WHERE event_id = ? AND user_id = ?'
        );

        $stmt->execute([$eventId, $userId]);
    }

    public function findCreatedByUser(int $userId): array
    {
        $sql = "
            SELECT 
                e.*,
                c.name AS category_name,
                (
                    SELECT COUNT(*)
                    FROM event_participants ep
                    WHERE ep.event_id = e.id
                ) AS participant_count
            FROM events e
            JOIN categories c ON c.id = e.category_id
            WHERE e.creator_id = ?
            ORDER BY e.event_datetime ASC
        ";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$userId]);

        return $stmt->fetchAll();
    }

    public function findJoinedByUser(int $userId): array
    {
        $sql = "
            SELECT 
                e.*,
                c.name AS category_name,
                u.username AS creator_name,
                (
                    SELECT COUNT(*)
                    FROM event_participants ep2
                    WHERE ep2.event_id = e.id
                ) AS participant_count
            FROM event_participants ep
            JOIN events e ON e.id = ep.event_id
            JOIN categories c ON c.id = e.category_id
            JOIN users u ON u.id = e.creator_id
            WHERE ep.user_id = ?
            ORDER BY e.event_datetime ASC
        ";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$userId]);

        return $stmt->fetchAll();
    }

    public function search(?string $query, ?int $categoryId): array
    {
        $sql = "
            SELECT
                e.*,
                c.name AS category_name,
                u.username AS creator_name,
                (
                    SELECT COUNT(*)
                    FROM event_participants ep
                    WHERE ep.event_id = e.id
                ) AS participant_count
            FROM events e
            JOIN categories c ON c.id = e.category_id
            JOIN users u ON u.id = e.creator_id
            WHERE e.event_datetime > NOW()
        ";

        $params = [];

        if ($query !== null && $query !== '') {
            $sql .= " AND (e.title LIKE ? OR e.description LIKE ?)";
            $params[] = '%' . $query . '%';
            $params[] = '%' . $query . '%';
        }

        if ($categoryId !== null && $categoryId > 0) {
            $sql .= " AND e.category_id = ?";
            $params[] = $categoryId;
        }

        $sql .= " ORDER BY e.event_datetime ASC";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll();
    }
}