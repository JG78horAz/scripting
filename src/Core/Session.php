<?php

namespace App\Core;

class Session
{
    public function getUserId(): ?int
    {
        return isset($_SESSION['user_id']) ? (int) $_SESSION['user_id'] : null;
    }

    public function setUserId(int $userId): void
    {
        $_SESSION['user_id'] = $userId;
    }

    public function isLoggedIn(): bool
    {
        return $this->getUserId() !== null;
    }

    public function logout(): void
    {
        $_SESSION = [];
        session_destroy();
    }
}