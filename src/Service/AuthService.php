<?php

namespace App\Service;

use App\Core\Session;
use App\Repository\UserRepository;

class AuthService
{
    public function __construct(
        private UserRepository $userRepository,
        private Session $session
    ) {
    }

    public function register(string $username, string $password): array
    {
        $username = trim($username);

        if ($username === '' || strlen($username) < 3) {
            return [
                'success' => false,
                'message' => 'Der Benutzername muss mindestens 3 Zeichen lang sein.',
            ];
        }

        if (strlen($password) < 4) {
            return [
                'success' => false,
                'message' => 'Das Passwort muss mindestens 4 Zeichen lang sein.',
            ];
        }

        if ($this->userRepository->findByUsername($username) !== null) {
            return [
                'success' => false,
                'message' => 'Dieser Benutzername ist bereits vergeben.',
            ];
        }

        $passwordHash = password_hash($password, PASSWORD_DEFAULT);
        $userId = $this->userRepository->create($username, $passwordHash);

        $this->session->setUserId($userId);

        return [
            'success' => true,
            'message' => 'Registrierung erfolgreich.',
        ];
    }

    public function login(string $username, string $password): array
    {
        $username = trim($username);
        $user = $this->userRepository->findByUsername($username);

        if ($user === null || !password_verify($password, $user['password_hash'])) {
            return [
                'success' => false,
                'message' => 'Benutzername oder Passwort ist falsch.',
            ];
        }

        $this->session->setUserId((int)$user['id']);

        return [
            'success' => true,
            'message' => 'Login erfolgreich.',
        ];
    }

    public function logout(): void
    {
        $this->session->logout();
    }

    public function isLoggedIn(): bool
    {
        return $this->session->isLoggedIn();
    }

    public function getCurrentUserId(): ?int
    {
        return $this->session->getUserId();
    }

    public function getCurrentUser(): ?array
    {
        $userId = $this->session->getUserId();

        if ($userId === null) {
            return null;
        }

        return $this->userRepository->findById($userId);
    }
}