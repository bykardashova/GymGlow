<?php

ini_set('session.use_strict_mode', '1');

session_set_cookie_params([
    'httponly' => true,
    'samesite' => 'Lax'
]);
session_start();

require_once __DIR__ . '/../src/Controllers/HomeController.php';
require_once __DIR__. '/../src/Config/Database.php';
require_once __DIR__ . '/../src/Repositories/UserRepository.php';
require_once __DIR__ . '/../src/Controllers/UserController.php';
require_once __DIR__ . '/../src/Controllers/DashboardController.php';
require_once __DIR__ . '/../src/Controllers/ExerciseController.php';
require_once __DIR__ . '/../src/Controllers/WorkoutController.php';
require_once __DIR__ . '/../src/Controllers/WorkoutExerciseController.php';

$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$database = new Database();
$pdo = $database->connect();
$userRepository = new UserRepository($pdo);
$userService = new UserService($userRepository);
$userController = new UserController($userService);
$categoryRepository = new CategoryRepository($pdo);
$exerciseRepository = new ExerciseRepository($pdo);
$exerciseService = new ExerciseService($exerciseRepository, $categoryRepository);
$exerciseController = new ExerciseController($exerciseService);
$workoutRepository = new WorkoutRepository($pdo);
$workoutService = new WorkoutService($workoutRepository);
$workoutController = new WorkoutController($workoutService);
$workoutExerciseRepository = new WorkoutExerciseRepository($pdo);
$workoutExerciseService = new WorkoutExerciseService(
    $workoutExerciseRepository,
    $workoutRepository,
    $exerciseRepository
);
$workoutExerciseController = new WorkoutExerciseController($workoutExerciseService);

if ($path === '/') {
    $controller = new HomeController();
    $controller->index();

} elseif ($path === '/register' && $_SERVER['REQUEST_METHOD'] === 'GET') {
    $userController->showRegister();

} elseif ($path === '/register' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $userController->register();
} elseif ($path === '/login' && $_SERVER['REQUEST_METHOD'] === 'GET') {
    $userController->showLogin();

} elseif ($path === '/login' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $userController->login();

} elseif ($path === '/dashboard') {
    $dashboardController = new DashboardController();
    $dashboardController->index();

} elseif ($path === '/logout' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $userController->logout();
} elseif ($path === '/exercises' && $_SERVER['REQUEST_METHOD'] === 'GET') {
    $exerciseController->index();
} elseif ($path === '/workouts' && $_SERVER['REQUEST_METHOD'] === 'GET') {
    $workoutController->index();
} elseif ($path === '/workouts/create' && $_SERVER['REQUEST_METHOD'] === 'GET') {
    $workoutController->showCreate();
} elseif ($path === '/workouts/create' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $workoutController->create();
} elseif ($path === '/workouts/edit' && $_SERVER['REQUEST_METHOD'] === 'GET') {
    $workoutController->showEdit();
} elseif ($path === '/workouts/edit' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $workoutController->update();
} elseif ($path === '/workouts/delete' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $workoutController->delete();
} elseif ($path === '/workouts/details' && $_SERVER['REQUEST_METHOD'] === 'GET') {
    $workoutExerciseController->showDetails();
} elseif ($path === '/workouts/exercises/add' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $workoutExerciseController->create();
} elseif ($path === '/workouts/exercises/edit' && $_SERVER['REQUEST_METHOD'] === 'GET') {
    $workoutExerciseController->showEdit();
} elseif ($path === '/workouts/exercises/edit' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $workoutExerciseController->update();
} elseif ($path === '/workouts/exercises/delete' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $workoutExerciseController->delete();
} else {
    http_response_code(404);
    echo "Page not found";
}