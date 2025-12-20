<?php

namespace App\Dao;

require_once __DIR__ . "/UserDao.php";
require_once dirname(__DIR__) . "/utils/Mapper.php";

use App\Dao\UserDao;
use App\Models\User;
use Mapper;
use PDO;

class MySqlUserDao implements UserDao
{

    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function getUserById(int $id): ?User
    {
        $query = "SELECT id,fullname,email,pass FROM users 
        WHERE id = :id";

        $stmt = $this->pdo->prepare($query);
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($row == null) return null;
        return Mapper::toUser($row);
    }

    public function getUserByEmail(string $email): ?User
    {
        $query = "SELECT id,fullname,email,pass FROM users 
        WHERE email = :email";

        $stmt = $this->pdo->prepare($query);

        $stmt->execute(['email' => $email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($user == null) return null;
        return Mapper::toUser($user);
    }

    public function insert(User $user)
    {
        $query = "INSERT INTO users(fullname,email,pass) 
        VALUES (:fullname,:email,:pass)";

        $stmt = $this->pdo->prepare($query);

        return $stmt->execute(
            [
                'fullname' => $user->getName(),
                'email' => $user->getEmail(),
                'pass' => $user->getPassword()
            ]
        );
    }
}
