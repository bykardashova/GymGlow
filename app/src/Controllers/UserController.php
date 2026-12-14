<?php 
require_once __DIR__ . '/../Services/UserService.php';

class UserController {
    private UserService $service;

    public function __construct(UserService $service) {
        $this->service = $service;
    }

    public function showRegister(): void {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32)); // Generate a CSRF token for the registration form

       $error = null;
       require __DIR__ . '/../Views/register.php';
    }

    public function register(): void {
        // Check if the CSRF token is valid
        $token = $_POST['csrf_token'] ?? '';
        if (!isset($_SESSION['csrf_token']) || !is_string($token) || !hash_equals($_SESSION['csrf_token'],$token)){
            http_response_code(403);
            echo "Invalid CSRF token";
            return;
        }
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
        
            require __DIR__ . '/../Views/register.php';
        


       
    }
}