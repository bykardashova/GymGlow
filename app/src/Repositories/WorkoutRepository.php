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

   
}
