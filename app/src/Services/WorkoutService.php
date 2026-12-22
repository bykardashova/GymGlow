<?php

require_once __DIR__ . '/../Repositories/WorkoutRepository.php';

class WorkoutService
{
    private WorkoutRepository $repository;

    public function __construct(WorkoutRepository $repository)
    {
        $this->repository = $repository;
    }

    public function getWorkouts(int $userId): array
    {
        return $this->repository->getByUserId($userId);
    }

    public function getWorkout(int $workoutId, int $userId): ?Workout
    {
        return $this->repository->findById($workoutId, $userId);
    }

    private function validate(string $name, string $date, string $notes): ?string
    {
        if ($name === '' || $date === '') {
            return "Name and date are required.";
        }

        if (strlen($name) > 100) {
            return "Workout name is too long.";
        }

        if (!preg_match('/^[1-9][0-9]{3}-[0-9]{2}-[0-9]{2}$/D', $date)) {
            return "Invalid workout date.";
        }

        $workoutDate = DateTime::createFromFormat('Y-m-d', $date);

        if ($workoutDate === false || $workoutDate->format('Y-m-d') !== $date) {
            return "Invalid workout date.";
        }

        if (strlen($notes) > 2000) {
            return "Notes are too long.";
        }

        return null;
    }

    public function create(int $userId, string $name, string $date, string $notes): ?string
    {
        $name = trim($name);
        $notes = trim($notes);

        $error = $this->validate($name, $date, $notes);

        if ($error !== null) {
            return $error;
        }

        $workout = new Workout();
        $workout->user_id = $userId;
        $workout->name = $name;
        $workout->workout_date = $date;
        $workout->notes = $notes;

        $this->repository->create($workout);

        return null;
    }

    public function update(int $workoutId, int $userId, string $name, string $date, string $notes): ?string
    {
        $workout = $this->getWorkout($workoutId, $userId);

        if ($workout === null) {
            return "Workout not found.";
        }

        $name = trim($name);
        $notes = trim($notes);

        $error = $this->validate($name, $date, $notes);

        if ($error !== null) {
            return $error;
        }

        $workout->name = $name;
        $workout->workout_date = $date;
        $workout->notes = $notes;

        $this->repository->update($workout);

        return null;
    }

    public function delete(int $workoutId, int $userId): bool
    {
        if ($this->getWorkout($workoutId, $userId) === null) {
            return false;
        }

        $this->repository->delete($workoutId, $userId);

        return true;
    }
}
