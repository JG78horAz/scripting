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
                COUNT(ep.user_id) AS participant_count
            FROM events e
            JOIN categories c ON c.id = e.category_id
            JOIN users u ON u.id = e.creator_id
            LEFT JOIN event_participants ep ON ep.event_id = e.id
            WHERE e.event_datetime > NOW()
            GROUP BY e.id
            ORDER BY e.event_datetime ASC
        ";

        $stmt = $this->pdo->query($sql);
        return $stmt->fetchAll();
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
}