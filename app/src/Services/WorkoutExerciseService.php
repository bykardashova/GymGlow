<?php

require_once __DIR__ . '/../Repositories/WorkoutExerciseRepository.php';
require_once __DIR__ . '/../Repositories/WorkoutRepository.php';
require_once __DIR__ . '/../Repositories/ExerciseRepository.php';

class WorkoutExerciseService
{
    private WorkoutExerciseRepository $repository;
    private WorkoutRepository $workoutRepository;
    private ExerciseRepository $exerciseRepository;

    public function __construct(
        WorkoutExerciseRepository $repository,
        WorkoutRepository $workoutRepository,
        ExerciseRepository $exerciseRepository
    ) {
        $this->repository = $repository;
        $this->workoutRepository = $workoutRepository;
        $this->exerciseRepository = $exerciseRepository;
    }

    public function getWorkout(int $workoutId, int $userId): ?Workout
    {
        return $this->workoutRepository->findById($workoutId, $userId);
    }

    public function getWorkoutExercises(int $workoutId, int $userId): array
    {
        if ($this->getWorkout($workoutId, $userId) === null) {
            return [];
        }

        return $this->repository->getByWorkoutId($workoutId);
    }

    public function getAvailableExercises(): array
    {
        return $this->exerciseRepository->getAll();
    }
    public function create(
        int $workoutId,
        int $userId,
        string $exerciseId,
        string $sets,
        string $reps,
        string $weight
    ): ?string {
        if ($this->getWorkout($workoutId, $userId) === null) {
            return "Workout not found.";
        }

        $exerciseId = filter_var($exerciseId, FILTER_VALIDATE_INT);

        if ($exerciseId === false || !$this->exerciseRepository->exists($exerciseId)) {
            return "Invalid exercise.";
        }

        $error = $this->validate($sets, $reps, $weight);

        if ($error !== null) {
            return $error;
        }

        $exercise = new WorkoutExercise();
        $exercise->workout_id = $workoutId;
        $exercise->exercise_id = $exerciseId;
        $exercise->sets = (int) $sets;
        $exercise->reps = (int) $reps;
        $exercise->weight = (float) $weight;

        $this->repository->create($exercise);

        return null;
    }
    private function validate(string $sets, string $reps, string $weight): ?string
    {
        $sets = filter_var($sets, FILTER_VALIDATE_INT);
        $reps = filter_var($reps, FILTER_VALIDATE_INT);

        if ($sets === false || $sets < 1 || $sets > 2147483647) {
            return "Invalid number of sets.";
        }

        if ($reps === false || $reps < 1 || $reps > 2147483647) {
            return "Invalid number of repetitions.";
        }

        if (!preg_match('/^[0-9]{1,4}(\.[0-9]{1,2})?$/D', $weight)) {
            return "Invalid weight.";
        }

        return null;
    }
    public function getWorkoutExercise(int $id, int $workoutId, int $userId): ?WorkoutExercise
    {
        if ($this->getWorkout($workoutId, $userId) === null) {
            return null;
        }

        return $this->repository->findById($id, $workoutId);
    }

    public function update(
        int $id,
        int $workoutId,
        int $userId,
        string $sets,
        string $reps,
        string $weight
    ): ?string {
        $exercise = $this->getWorkoutExercise($id, $workoutId, $userId);

        if ($exercise === null) {
            return "Exercise not found.";
        }

        $error = $this->validate($sets, $reps, $weight);

        if ($error !== null) {
            return $error;
        }

        $exercise->sets = (int) $sets;
        $exercise->reps = (int) $reps;
        $exercise->weight = (float) $weight;

        $this->repository->update($exercise);

        return null;
    }

    public function delete(int $id, int $workoutId, int $userId): bool
    {
        if ($this->getWorkoutExercise($id, $workoutId, $userId) === null) {
            return false;
        }

        $this->repository->delete($id, $workoutId);

        return true;
    }
}
