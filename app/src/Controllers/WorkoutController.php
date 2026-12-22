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

    public function showEdit(): void
    {
        Auth::requireLogin();

        $workoutId = filter_var($_GET['id'] ?? 0, FILTER_VALIDATE_INT);

        if ($workoutId === false || $workoutId < 1) {
            http_response_code(404);
            echo "Workout not found.";
            return;
        }

        $workout = $this->service->getWorkout(
            $workoutId,
            $_SESSION['user_id']
        );

        if ($workout === null) {
            http_response_code(404);
            echo "Workout not found.";
            return;
        }

        if (!isset($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }

        $error = null;

        require __DIR__ . '/../Views/edit-workout.php';
    }

    public function update(): void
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

        $workoutId = filter_var($_POST['id'] ?? 0, FILTER_VALIDATE_INT);

        if ($workoutId === false || $workoutId < 1) {
            http_response_code(404);
            echo "Workout not found.";
            return;
        }

        $workout = $this->service->getWorkout(
            $workoutId,
            $_SESSION['user_id']
        );

        if ($workout === null) {
            http_response_code(404);
            echo "Workout not found.";
            return;
        }

        $name = $_POST['name'] ?? '';
        $date = $_POST['workout_date'] ?? '';
        $notes = $_POST['notes'] ?? '';

        if (!is_string($name) || !is_string($date) || !is_string($notes)) {
            $error = "Invalid input.";
        } else {
            $error = $this->service->update(
                $workoutId,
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

        require __DIR__ . '/../Views/edit-workout.php';
    }

    public function delete(): void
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

        $workoutId = filter_var($_POST['id'] ?? 0, FILTER_VALIDATE_INT);

        if ($workoutId === false || $workoutId < 1) {
            http_response_code(404);
            echo "Workout not found.";
            return;
        }

        $deleted = $this->service->delete(
            $workoutId,
            $_SESSION['user_id']
        );

        if (!$deleted) {
            http_response_code(404);
            echo "Workout not found.";
            return;
        }

        header('Location: /workouts', true, 303);
        exit;
    }
}
