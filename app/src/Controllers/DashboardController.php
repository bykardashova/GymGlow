<?php

class DashboardController{
    public function index(): void {
        if(!isset($_SESSION['user_id'])){
            header('Location: /login');
            exit;
        }
        require __DIR__ . '/../Views/dashboard.php';
    }
}