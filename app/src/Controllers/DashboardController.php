<?php

require_once __DIR__ . '/../Helpers/Auth.php';

class DashboardController
{
    public function index(): void
    {
        Auth::requireLogin();

        require __DIR__ . '/../Views/dashboard.php';
    }
}