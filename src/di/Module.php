<?php
namespace App\Di;

require_once __DIR__ . "/Container.php";
require_once dirname(__DIR__) . "/controllers/UserController.php";
require_once dirname(__DIR__) . "/controllers/AuthController.php";
require_once dirname(__DIR__) . "/services/UserService.php";
require_once dirname(__DIR__) . "/services/AuthService.php";
require_once dirname(__DIR__) . "/repositories/UserRepo.php";
require_once dirname(__DIR__) . "/dao/MySqlUserDao.php";
require_once dirname(__DIR__) . "/core/Database.php";

use App\Controllers\AuthController;
use App\Controllers\UserController;
use App\Dao\MySqlUserDao;
use App\Repositories\UserRepo;
use App\Services\UserService;
use App\Services\AuthService;
use App\Core\Database;
use App\Dao\UserDao;
use PDO;


class Module
{
    private Container $container;

    function __construct()
    {
        $this->container = new Container();
    }

    private function providePdo():PDO{
        
        return Database::instance();
    }

    private function provideDao():UserDao{       
        return new MySqlUserDao($this->providePdo());
    }

    private function provideUserRepo():UserRepo{
        return new UserRepo($this->provideDao());
    }

    private function provideUserService():UserService{
        
        return new UserService($this->provideUserRepo());
    }

     private function provideAuthService():AuthService{
        
        return new AuthService($this->provideUserRepo());
    }

    public function provideUserController():UserController{
        return new UserController($this->provideUserService());
    }

    public function provideAuthController():AuthController{
        return new AuthController($this->provideAuthService());
    }
}
