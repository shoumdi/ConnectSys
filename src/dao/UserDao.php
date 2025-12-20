<?php
namespace App\Dao;
require_once dirname(__DIR__) . "/models/User.php";
use App\Models\User;
use App\Domain\Entities\Contact;

interface UserDao{
    public function getUserById(int $id): ?User;
    public function getUserByEmail(string $email): ?User;
    public function insert(User $user);
}