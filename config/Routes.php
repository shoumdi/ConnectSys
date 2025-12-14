<?php
namespace Config;

use App\Controllers\AuthController;
use App\Controllers\UserController;
use App\Di\Module;
use App\Middlewares\AuthMiddleware;

/*
*@$routes
*routes are the end points of http req,
*they are composed of
*1.request method
*2.req path
*3.req middlewares
*4.controller and methode
*/
require_once dirname(__DIR__) . "/src/di/Module.php";
$module = new Module();

 $routes = [
    "GET"=>[
        "/home"=>[[AuthMiddleware::class],$module->provideUserController(),'showHome'],
        "/profile"=>[[AuthMiddleware::class],$module->provideUserController(),'showprofile'],
        "/contacts"=>[[AuthMiddleware::class],$module->provideUserController(),'showContacts'],
        "/login"=>[[AuthMiddleware::class],$module->provideAuthController(),'showLogin'],
        "/signup"=>[[AuthMiddleware::class],$module->provideAuthController(),'showSignup'],
        "/logout"=>[[AuthMiddleware::class],$module->provideAuthController(),'logout'],
    ],
    "POST"=>[
        "/login"=>[[],$module->provideAuthController(),'login'],
        "/register"=>[[],$module->provideAuthController(),'register']
    ]
 ];