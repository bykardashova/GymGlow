<?php 

class User {
    public ?int $id = null;
    public string $name;
    public string $email;
    public string $password_hash;
    public ?string $created_at = null;
}