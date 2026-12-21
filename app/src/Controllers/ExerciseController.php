<?php

require_once __DIR__ . '/../Services/ExerciseService.php';
require_once __DIR__ . '/../Helpers/Auth.php';

class ExerciseController
{
    private ExerciseService $service;

    public function __construct(ExerciseService $service)
    {
        $this->service = $service;
    }

    public function index(): void
    {
        Auth::requireLogin();

        $categoryId = filter_var($_GET['category'] ?? 0, FILTER_VALIDATE_INT);

        if ($categoryId === false || $categoryId < 0) {
            $categoryId = 0;
        }

        $search = $_GET['search'] ?? '';

        if (!is_string($search)) {
            $search = '';
        }

        $categories = $this->service->getCategories();
        $exercises = $this->service->getExercises($categoryId, $search);

        require __DIR__ . '/../Views/exercises.php';
    }
}