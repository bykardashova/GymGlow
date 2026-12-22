<?php

require_once __DIR__ . '/../Models/WorkoutExercise.php';

class WorkoutExerciseRepository
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function getByWorkoutId(int $workoutId): array
    {
        $sql = "SELECT workout_exercises.*, exercises.name AS exercise_name
                FROM workout_exercises
                JOIN exercises ON workout_exercises.exercise_id = exercises.id
                WHERE workout_exercises.workout_id = :workout_id";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['workout_id' => $workoutId]);

        return $stmt->fetchAll(PDO::FETCH_CLASS, WorkoutExercise::class);
    }

    public function create(WorkoutExercise $exercise): void
    {
        $sql = "INSERT INTO workout_exercises
                (workout_id, exercise_id, sets, reps, weight)
                VALUES (:workout_id, :exercise_id, :sets, :reps, :weight)";

        $stmt = $this->pdo->prepare($sql);

        $stmt->execute([
            'workout_id' => $exercise->workout_id,
            'exercise_id' => $exercise->exercise_id,
            'sets' => $exercise->sets,
            'reps' => $exercise->reps,
            'weight' => $exercise->weight
        ]);
    }
    public function findById(int $id, int $workoutId): ?WorkoutExercise
    {
        $sql = "SELECT * FROM workout_exercises
            WHERE id = :id AND workout_id = :workout_id";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            'id' => $id,
            'workout_id' => $workoutId
        ]);

        $exercise = $stmt->fetchObject(WorkoutExercise::class);

        return $exercise === false ? null : $exercise;
    }

    public function update(WorkoutExercise $exercise): void
    {
        $sql = "UPDATE workout_exercises
            SET sets = :sets, reps = :reps, weight = :weight
            WHERE id = :id AND workout_id = :workout_id";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            'sets' => $exercise->sets,
            'reps' => $exercise->reps,
            'weight' => $exercise->weight,
            'id' => $exercise->id,
            'workout_id' => $exercise->workout_id
        ]);
    }

    public function delete(int $id, int $workoutId): void
    {
        $sql = "DELETE FROM workout_exercises
            WHERE id = :id AND workout_id = :workout_id";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            'id' => $id,
            'workout_id' => $workoutId
        ]);
    }
}
