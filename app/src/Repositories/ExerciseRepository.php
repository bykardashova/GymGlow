<?php

require_once __DIR__ . '/../Models/Exercise.php';

class ExerciseRepository
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function getAll(): array
    {
        $sql = "SELECT * FROM exercises";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_CLASS, Exercise::class);
    }
    public function getByCategory(int $categoryId): array
    {
        $sql = "SELECT * FROM exercises WHERE category_id = :category_id";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['category_id' => $categoryId]);

        return $stmt->fetchAll(PDO::FETCH_CLASS, Exercise::class);
    }
    public function search(string $name): array
    {
        $sql = "SELECT * FROM exercises WHERE name LIKE :name";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['name' => '%' . $name . '%']);

        return $stmt->fetchAll(PDO::FETCH_CLASS, Exercise::class);
    }
    public function exists(int $exerciseId): bool
    {
        $sql = "SELECT id FROM exercises WHERE id = :id";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['id' => $exerciseId]);

        return $stmt->fetch() !== false;
    }
}
