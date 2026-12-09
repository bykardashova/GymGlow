<?php 
require_once __DIR__ . '/../Services/UserService.php';

class UserController {
    private UserService $service;

    public function __construct(UserService $service) {
        $this->service = $service;
    }

    public function showRegister(): void {
       $error = null;
       require __DIR__ . '/../../Views/register.php';
    }

    public function register(): void {
        $name = $_POST['name'] ?? '';
        $email = $_POST['email'] ?? '';
        $password = $_POST['password'] ?? '';

        if (!is_string($name) || !is_string($email) || !is_string($password)) {
            $error = "Invalid input.";

        } else{
            
            $error = $this->service->register($name, $email, $password);
        }
        if($error=== null){
            header('Location: /login',true,303);
            exit;
        } 
        
            require __DIR__ . '/../../Views/register.php';
        


       
    }
}