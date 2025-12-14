<?php
namespace App\Services;

require_once dirname(__DIR__) . "/models/User.php";
require_once dirname(__DIR__) . "/repositories/UserRepo.php";

use App\Models\User;
use App\Repositories\UserRepo;

class AuthService{
    private UserRepo $repo;

    public function __construct(UserRepo $repo)
    {
        $this->repo = $repo;
    }

    public function login(String $email,String $password): bool
    {
        $user = $this->repo->findByEmail($email);
        if(!$user)
            return false;
        if (!password_verify($password, $user->getPasswordHash())) {
            return false;
        }

        $_SESSION['user_id'] = $user->getId();
        $_SESSION['email'] = $user->getEmail();

        return true;
    }

    public function register(String $name,String $email,String $password):bool{

        $oldUser = $this->repo->findByEmail($email);

        if($oldUser) return false; // email already registred

        // die('Reached here');

        $passhash = password_hash($password,PASSWORD_BCRYPT);

        $user = new User($name,$email,$passhash);

        $this->repo->save($user);
        return true;
    }
}