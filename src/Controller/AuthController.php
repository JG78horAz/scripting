<?php

namespace App\Controller;

use App\Core\View;
use App\Service\AuthService;

class AuthController
{
    public function __construct(private AuthService $authService)
    {
    }

    public function login(): void
    {
        $error = null;
        $username = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username = $_POST['username'] ?? '';
            $password = $_POST['password'] ?? '';

            $result = $this->authService->login($username, $password);

            if ($result['success']) {
                header('Location: index.php');
                exit;
            }

            $error = $result['message'];
        }

        View::render('login', [
            'title' => 'Login',
            'error' => $error,
            'username' => $username,
        ]);
    }

    public function register(): void
    {
        $error = null;
        $username = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username = $_POST['username'] ?? '';
            $password = $_POST['password'] ?? '';

            $result = $this->authService->register($username, $password);

            if ($result['success']) {
                header('Location: index.php');
                exit;
            }

            $error = $result['message'];
        }

        View::render('register', [
            'title' => 'Registrieren',
            'error' => $error,
            'username' => $username,
        ]);
    }

    public function logout(): void
    {
        $this->authService->logout();

        header('Location: index.php');
        exit;
    }
}