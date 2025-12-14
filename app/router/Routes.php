<?php
namespace App\Router;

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
require_once dirname(__DIR__) . "/di/Module.php";
$module = new Module();

 $routes = [
    "GET"=>[
        "/home"=>[[AuthMiddleware::class],$module->provideUserController(),'index'],
        "/users"=>[[AuthMiddleware::class],UserController::class,'index'],
        "/login"=>[[AuthMiddleware::class],AuthController::class,'showLogin'],
        "/contacts"=>[[AuthMiddleware::class],UserController::class,'showContacts'],
    ],
    "POST"=>[
        "/login"=>[[],AuthController::class,'login'],
        "/register"=>[[],AuthController::class,'register']
    ]
 ];