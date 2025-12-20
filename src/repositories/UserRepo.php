<?php

namespace App\Repositories;

use App\Dao\UserDao;
use App\Models\User;

class UserRepo {
    private UserDao $dao;
    public function __construct(UserDao $dao)
    {
        $this->dao = $dao;
    }

    public function findByEmail(string $email):?User{
        return $this->dao->getUserByEmail($email);
    }
    public function findUserById(int $id):?User{
        return $this->dao->getUserById($id);
    }

    public function save(User $user){
        $this->dao->insert($user);
    }
}