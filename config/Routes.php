<?php
namespace Config;



require_once dirname(__DIR__) . '/src/controllers/UserController.php';
require_once dirname(__DIR__) . '/src/auth/SessionAuthContext.php';
require_once dirname(__DIR__) . '/src/router/Route.php';

use App\Auth\SessionAuthContext;
use App\Controllers\AuthController;
use App\Controllers\UserController;
use App\Middlewares\AuthMiddleware;
use App\Router\Route;

/*
*@$routes
*routes are the end points of http req,
*they are composed of
*1.request method
*2.req path
*3.req middlewares
*4.controller and methode
*/

$authContext = new SessionAuthContext();
$router = new Route($authContext);
$middleware = new AuthMiddleware($authContext);


$router->get(root:'/home',array:[UserController::class,'showHome']);
$router->get(root:'/profile',middlewares:[$middleware],array:[UserController::class,'showProfile']);
$router->get(root:'/contacts',middlewares:[$middleware],array:[UserController::class,'showContacts']);
$router->get(root:'/login',array:[AuthController::class,'showLogin']);
$router->get(root:'/signup',array:[AuthController::class,'showSignup']);
$router->get(root:'/logout',array:[AuthController::class,'logout']);
$router->post(root:'/login',array:[AuthController::class,'login']);
$router->post(root:'/register',array:[AuthController::class,'register']);