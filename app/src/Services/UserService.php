<?php 
require_once __DIR__ . '/../Repositories/UserRepository.php';

class UserService{
    private UserRepository $repository;

    public function __construct(UserRepository $repository){
        $this->repository = $repository;
    }

    public function register(string $name, string $email, string $password): ?string
    {
      $name = trim($name); //trim stays for String Lenght,so helps to check the length of the string. the same as name.Lenght in c#.
      $email = trim($email);

      if($name === '' || $email === '' || $password === ''){
          return "All fields are required.";
      }
      //filter_var is a function to validate email format
      if(!filter_var($email, FILTER_VALIDATE_EMAIL)){
          return "Invalid email address.";
      }
      if (strlen($name) > 100 || strlen($email) > 255) {
    return "Name or email is too long.";

    $user = $this->repository->findByEmail($email);
    if($user === null){
        return null; // User does not exist, registration can be completed.
    }
    if(!password_verify($password, $user->password_hash)){
        return null; // Password does not match, registration can be completed.
    }
    return $user; // User exists and password matches, registration cannot be completed.
}

if (strlen($password) < 8) {
    return "Password must contain at least 8 characters.";
}
    if ($this->repository->emailExists($email)){
        return "Email already exists.";
    }
    $user=new User();
    $user->name = $name;
    $user->email = $email;
    $user->password_hash = password_hash($password, PASSWORD_DEFAULT); //password_hash is a function to hash the password using a strong algorithm
    $this->repository->create($user); //saves the user to the database
    return null; // Registration successful
    }
    public function login(string $email, string $password): ?User {
        $email = trim($email);
        if ($email === '' || $password === '') {
            return null; // Invalid input
        }
                
        $user = $this->repository->findByEmail($email);
        if ($user === null) {
            return null; // User not found
        }
        if (!password_verify($password, $user->password_hash)) {
            return null; // Invalid password
        }
        return $user; // Login successful
    }
}