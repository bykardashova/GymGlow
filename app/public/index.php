<?php
session_start();
require_once __DIR__ . '/../src/Controllers/HomeController.php';
require_once __DIR__. '/../src/Config/Database.php';
require_once __DIR__ . '/../src/Repositories/UserRepository.php';
require_once __DIR__ . '/../src/Controllers/UserController.php';


$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$database = new Database();
$pdo = $database->connect();
$userRepository = new UserRepository($pdo);
$userService = new UserService($userRepository);
$userController = new UserController($userService);

if ($path === '/') {
    $controller = new HomeController();
    $controller->index();

} elseif ($path === '/register' && $_SERVER['REQUEST_METHOD'] === 'GET') {
    $userController->showRegister();

} elseif ($path === '/register' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $userController->register();

} else {
    http_response_code(404);
    echo "Page not found";
}