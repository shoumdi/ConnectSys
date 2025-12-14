<?php

namespace App\Dao;
require_once __DIR__ . "/UserDao.php";
use App\Dao\UserDao;
use App\Models\User;
use App\Domain\Entities\Contact;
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
        $query = "SELECT * FROM users 
        WHERE id = :id";

        $stmt = $this->pdo->prepare($query);

        $stmt->execute(['id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function insert(User $user)
    {
        $query = "INSERT INTO users (fullname,email, password) 
        VALUES (:fullname,:lname,:email, :password)";

        $stmt = $this->pdo->prepare($query);

        return $stmt->execute(
            [
                'fullname' => $user->getName(),
                'email' => $user->getEmail(),
                'password' => $user->getPassword()
            ]
        );
    }

    public function update(Contact $contact)
    {
        // to do
    }

    public function delete(int $id): void
    {
        //to do
    }
}
