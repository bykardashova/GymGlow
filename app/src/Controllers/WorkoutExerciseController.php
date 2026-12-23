<?php

require_once __DIR__ . '/../Services/WorkoutExerciseService.php';
require_once __DIR__ . '/../Helpers/Auth.php';

class WorkoutExerciseController
{
    private WorkoutExerciseService $service;

    public function __construct(WorkoutExerciseService $service)
    {
        $this->service = $service;
    }

    public function showDetails(): void
    {
        Auth::requireLogin();

        $workoutId = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);

        if ($workoutId === false) {
            http_response_code(404);
            echo "Workout not found.";
            return;
        }

        $this->renderDetails($workoutId, null);
    }

    private function renderDetails(int $workoutId, ?string $error): void
    {
        $userId = $_SESSION['user_id'];
        $workout = $this->service->getWorkout($workoutId, $userId);

        if ($workout === null) {
            http_response_code(404);
            echo "Workout not found.";
            return;
        }

        if (!isset($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }

        $workoutExercises = $this->service->getWorkoutExercises($workoutId, $userId);
        $exercises = $this->service->getAvailableExercises();

        require __DIR__ . '/../Views/workout-details.php';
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

        $workoutId = filter_var($_POST['workout_id'] ?? '', FILTER_VALIDATE_INT);

        if ($workoutId === false) {
            http_response_code(404);
            echo "Workout not found.";
            return;
        }

        $exerciseId = $_POST['exercise_id'] ?? '';
        $sets = $_POST['sets'] ?? '';
        $reps = $_POST['reps'] ?? '';
        $weight = $_POST['weight'] ?? '';

        if (
            !is_string($exerciseId) || !is_string($sets) ||
            !is_string($reps) || !is_string($weight)
        ) {
            $error = "Invalid input.";
        } else {
            $error = $this->service->create(
                $workoutId,
                $_SESSION['user_id'],
                $exerciseId,
                $sets,
                $reps,
                $weight
            );
        }

        if ($error === null) {
            header('Location: /workouts/details?id=' . $workoutId, true, 303);
            exit;
        }

        $this->renderDetails($workoutId, $error);
    }
    public function showEdit(): void
    {
        Auth::requireLogin();

        $id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
        $workoutId = filter_var($_GET['workout_id'] ?? '', FILTER_VALIDATE_INT);

        if ($id === false || $workoutId === false) {
            http_response_code(404);
            echo "Exercise not found.";
            return;
        }

        $this->renderEdit($id, $workoutId, null);
    }

    private function renderEdit(int $id, int $workoutId, ?string $error): void
    {
        $exercise = $this->service->getWorkoutExercise(
            $id,
            $workoutId,
            $_SESSION['user_id']
        );

        if ($exercise === null) {
            http_response_code(404);
            echo "Exercise not found.";
            return;
        }

        if (!isset($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }

        require __DIR__ . '/../Views/edit-workout-exercise.php';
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

        $id = filter_var($_POST['id'] ?? '', FILTER_VALIDATE_INT);
        $workoutId = filter_var($_POST['workout_id'] ?? '', FILTER_VALIDATE_INT);

        if ($id === false || $workoutId === false) {
            http_response_code(404);
            echo "Exercise not found.";
            return;
        }

        $sets = $_POST['sets'] ?? '';
        $reps = $_POST['reps'] ?? '';
        $weight = $_POST['weight'] ?? '';

        if (!is_string($sets) || !is_string($reps) || !is_string($weight)) {
            $error = "Invalid input.";
        } else {
            $error = $this->service->update(
                $id,
                $workoutId,
                $_SESSION['user_id'],
                $sets,
                $reps,
                $weight
            );
        }

        if ($error === null) {
            header('Location: /workouts/details?id=' . $workoutId, true, 303);
            exit;
        }

        $this->renderEdit($id, $workoutId, $error);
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

        $id = filter_var($_POST['id'] ?? '', FILTER_VALIDATE_INT);
        $workoutId = filter_var($_POST['workout_id'] ?? '', FILTER_VALIDATE_INT);

        if ($id === false || $workoutId === false) {
            http_response_code(404);
            echo "Exercise not found.";
            return;
        }

        if (!$this->service->delete($id, $workoutId, $_SESSION['user_id'])) {
            http_response_code(404);
            echo "Exercise not found.";
            return;
        }

        header('Location: /workouts/details?id=' . $workoutId, true, 303);
        exit;
    }
}
