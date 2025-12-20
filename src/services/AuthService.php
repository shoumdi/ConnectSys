<?php
namespace App\Services;

require_once dirname(__DIR__) . "/models/User.php";
require_once dirname(__DIR__) . "/repositories/UserRepo.php";
require_once dirname(__DIR__) . "/auth/SessionAuthContext.php";

use App\Auth\AuthContext;
use App\Auth\SessionAuthContext;
use App\Models\User;
use App\Repositories\UserRepo;

class AuthService{
    private UserRepo $repo;
    private AuthContext $authCtx;

    public function __construct(UserRepo $repo)
    {
        $this->repo = $repo;
        // $this->authCtx = new SessionAuthContext();
    }

    public function login(String $email,String $password): bool
    {
        $user = $this->repo->findByEmail($email);
        if(!$user)
            return false;
        if (!password_verify($password, $user->getPassword())) {
            return false;
        }
        // die("niceeee");
        session_start();
        $_SESSION["user_id"] = $user->getId();
        return true;
    }

    public function register(String $name,String $email,String $password):bool{

        $user = $this->repo->findByEmail($email);

        if($user != null) return false; // email already registred

        $passhash = password_hash($password,PASSWORD_BCRYPT);

        $user = new User(null,$name,$email,$passhash);

        $this->repo->save($user);
        return $this->login($email,$password);
    }
}