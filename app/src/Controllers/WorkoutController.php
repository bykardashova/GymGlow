<?php

require_once __DIR__ . '/../Services/WorkoutService.php';
require_once __DIR__ . '/../Helpers/Auth.php';

class WorkoutController
{
    private WorkoutService $service;

    public function __construct(WorkoutService $service)
    {
        $this->service = $service;
    }

    public function index(): void
    {
        Auth::requireLogin();

        $workouts = $this->service->getWorkouts($_SESSION['user_id']);

        require __DIR__ . '/../Views/workouts.php';
    }

    public function showCreate(): void
    {
        Auth::requireLogin();

        if (!isset($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }

        $error = null;

        require __DIR__ . '/../Views/create-workout.php';
    }

    public function create(): void
    {
        Auth::requireLogin();

        $token = $_POST['csrf_token'] ?? '';

        if (
            !isset($_SESSION['csrf_token']) ||
            !is_string($token) ||
            !hash_equals($_SESSION['csrf_token'], $token)
        ) {

            http_response_code(403);
            echo "Invalid security token.";
            return;
        }

        $name = $_POST['name'] ?? '';
        $date = $_POST['workout_date'] ?? '';
        $notes = $_POST['notes'] ?? '';

        if (!is_string($name) || !is_string($date) || !is_string($notes)) {
            $error = "Invalid input.";
        } else {
            $error = $this->service->create(
                $_SESSION['user_id'],
                $name,
                $date,
                $notes
            );
        }

        if ($error === null) {
            header('Location: /workouts', true, 303);
            exit;
        }

        require __DIR__ . '/../Views/create-workout.php';
    }

}
