<?php

require_once __DIR__ . '/../Repositories/ExerciseRepository.php';
require_once __DIR__ . '/../Repositories/CategoryRepository.php';

class ExerciseService
{
    private ExerciseRepository $exerciseRepository;
    private CategoryRepository $categoryRepository;

    public function __construct(
        ExerciseRepository $exerciseRepository,
        CategoryRepository $categoryRepository
    ) {
        $this->exerciseRepository = $exerciseRepository;
        $this->categoryRepository = $categoryRepository;
    }

    public function getCategories(): array
    {
        return $this->categoryRepository->getAll();
    }

    public function getExercises(int $categoryId, string $search): array
    {
        $search = trim($search);

        if ($search !== '') {
            $exercises = $this->exerciseRepository->search($search);

            if ($categoryId > 0) {
                $filtered = [];

                foreach ($exercises as $exercise) {
                    if ($exercise->category_id === $categoryId) {
                        $filtered[] = $exercise;
                    }
                }

                return $filtered;
            }

            return $exercises;
        }

        if ($categoryId > 0) {
            return $this->exerciseRepository->getByCategory($categoryId);
        }

        return $this->exerciseRepository->getAll();
    }
}