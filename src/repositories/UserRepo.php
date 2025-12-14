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

    public function findByEmail($String){

    }

    public function save(User $user){
        $this->dao->insert($user);
    }
}