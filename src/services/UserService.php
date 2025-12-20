<?php
namespace App\Services;

require_once dirname(__DIR__) . "/models/HomeData.php";

use App\Models\User;
use App\Repositories\UserRepo;
use HomeData;

class UserService {
    private UserRepo $repo;
    public function __construct(UserRepo $repo)
    {
        $this->repo = $repo;
    }

    public function something(){

    }
    public function getUser():?User{
        return $this->repo->findUserById(15);
    }
    public function getHomeData():?HomeData{
        $user = $this->repo->findUserById(15);
        return new HomeData(
            userId: $user->getId() ?? null,
            userName: $user->getName() ?? null
        );
    }
    public function addContact(){
        
    }
}