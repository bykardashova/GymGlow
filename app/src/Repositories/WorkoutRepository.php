<?php

require_once __DIR__ . '/../Models/Workout.php';

class WorkoutRepository
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function getByUserId(int $userId): array
    {
        $sql = "SELECT * FROM workouts WHERE user_id = :user_id
                ORDER BY workout_date DESC";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['user_id' => $userId]);

        return $stmt->fetchAll(PDO::FETCH_CLASS, Workout::class);
    }

    public function create(Workout $workout): void
    {
        $sql = "INSERT INTO workouts (user_id, name, workout_date, notes)
                VALUES (:user_id, :name, :workout_date, :notes)";

        $stmt = $this->pdo->prepare($sql);

        $stmt->execute([
            'user_id' => $workout->user_id,
            'name' => $workout->name,
            'workout_date' => $workout->workout_date,
            'notes' => $workout->notes
        ]);
    }

    public function findById(int $workoutId, int $userId): ?Workout
    {
        $sql = "SELECT * FROM workouts
            WHERE id = :id AND user_id = :user_id";

        $stmt = $this->pdo->prepare($sql);

        $stmt->execute([
            'id' => $workoutId,
            'user_id' => $userId
        ]);

        $workout = $stmt->fetchObject(Workout::class);

        if ($workout === false) {
            return null;
        }

        return $workout;
    }

    public function update(Workout $workout): void
    {
        $sql = "UPDATE workouts
            SET name = :name,
                workout_date = :workout_date,
                notes = :notes
            WHERE id = :id AND user_id = :user_id";

        $stmt = $this->pdo->prepare($sql);

        $stmt->execute([
            'name' => $workout->name,
            'workout_date' => $workout->workout_date,
            'notes' => $workout->notes,
            'id' => $workout->id,
            'user_id' => $workout->user_id
        ]);
    }
    public function delete(int $workoutId, int $userId): void
    {
        $sql = "DELETE FROM workouts
            WHERE id = :id AND user_id = :user_id";

        $stmt = $this->pdo->prepare($sql);

        $stmt->execute([
            'id' => $workoutId,
            'user_id' => $userId
        ]);
    }
}
