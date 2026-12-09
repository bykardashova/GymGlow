<?php

require_once __DIR__ . '/../src/Controllers/HomeController.php';

$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

if ($path === '/') {
    $controller = new HomeController();
    $controller->index();
} else {
    http_response_code(404);
    echo "Page not found";
}