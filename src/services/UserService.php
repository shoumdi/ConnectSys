<?php

namespace App\Services;

use App\Repositories\UserRepo;

class UserService {
    private UserRepo $repo;
    public function __construct(UserRepo $repo)
    {
        $this->repo = $repo;
    }

    public function something(){

    }
    public function addContact(){
        
    }
}