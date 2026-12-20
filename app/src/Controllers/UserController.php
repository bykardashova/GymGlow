<?php

require_once __DIR__ . '/../Services/UserService.php';
require_once __DIR__ . '/../Helpers/Auth.php';

class UserController
{
    private UserService $service;

    public function __construct(UserService $service)
    {
        $this->service = $service;
    }

    public function showRegister(): void
    {
        if (Auth::isLoggedIn()) {
            header('Location: /dashboard');
            exit;
        }

        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));

        $error = null;
        require __DIR__ . '/../Views/register.php';
    }

    public function register(): void
    {
        if (Auth::isLoggedIn()) {
            header('Location: /dashboard', true, 303);
            exit;
        }

        // Check if the CSRF token is valid
        $token = $_POST['csrf_token'] ?? '';

        if (!isset($_SESSION['csrf_token']) ||
            !is_string($token) ||
            !hash_equals($_SESSION['csrf_token'], $token)) {

            http_response_code(403);
            echo "Invalid CSRF token";
            return;
        }

        $name = $_POST['name'] ?? '';
        $email = $_POST['email'] ?? '';
        $password = $_POST['password'] ?? '';

        if (!is_string($name) || !is_string($email) || !is_string($password)) {
            $error = "Invalid input.";
        } else {
            $error = $this->service->register($name, $email, $password);
        }

        if ($error === null) {
            header('Location: /login', true, 303);
            exit;
        }

        require __DIR__ . '/../Views/register.php';
    }

    public function showLogin(): void
    {
        if (Auth::isLoggedIn()) {
            header('Location: /dashboard');
            exit;
        }

        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));

        $error = null;
        require __DIR__ . '/../Views/login.php';
    }

    public function login(): void
    {
        if (Auth::isLoggedIn()) {
            header('Location: /dashboard', true, 303);
            exit;
        }

        // Check if the CSRF token is valid
        $token = $_POST['csrf_token'] ?? '';

        if (!isset($_SESSION['csrf_token']) ||
            !is_string($token) ||
            !hash_equals($_SESSION['csrf_token'], $token)) {

            http_response_code(403);
            echo "Invalid security token";
            return;
        }

        $email = $_POST['email'] ?? '';
        $password = $_POST['password'] ?? '';

        if (!is_string($email) || !is_string($password)) {
            $error = "Invalid input.";
        } else {
            $user = $this->service->login($email, $password);

            if ($user !== null) {
                session_regenerate_id(true);

                $_SESSION['user_id'] = $user->id;
                $_SESSION['user_name'] = $user->name;

                header('Location: /dashboard', true, 303);
                exit;
            }

            $error = "Invalid email or password.";
        }

        require __DIR__ . '/../Views/login.php';
    }

    public function logout(): void
    {
        $token = $_POST['csrf_token'] ?? '';

        if (!isset($_SESSION['csrf_token']) ||
            !is_string($token) ||
            !hash_equals($_SESSION['csrf_token'], $token)) {

            http_response_code(403);
            echo "Invalid security token";
            return;
        }

        $_SESSION = [];
        session_regenerate_id(true);

        header('Location: /login', true, 303);
        exit;
    }
}