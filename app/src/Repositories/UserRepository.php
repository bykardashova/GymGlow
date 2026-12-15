<?php
require_once __DIR__ . '/../Models/User.php';

class UserRepository{
    private PDO $pdo;
    public function __construct(PDO $pdo){
        $this->pdo = $pdo;
    }

    public function emailExists(string $email): bool{
       $sql = "SELECT id FROM users WHERE email = :email";
       $stmt = $this->pdo->prepare($sql);
       $stmt->execute(['email' => $email]);
       return $stmt->fetch() !==false;
    }

    public function create(User $user): void{
       $sql = "INSERT INTO users(name,email,password_hash) 
       VALUES (:name,:email,:password_hash)";
         $stmt = $this->pdo->prepare($sql);
            $stmt->execute([
                'name' => $user->name,
                'email' => $user->email,
                'password_hash' => $user->password_hash
            ]);
            
    
    }
    public function findByEmail(string $email): ?User{
        $sql = "SELECT * FROM users WHERE email = :email";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['email' => $email]);
        $user = $stmt->fetchObject(User::class);
        if($user === false){
            return null;
        }
        return $user;
    }
}