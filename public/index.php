<?php

require_once dirname(__DIR__) . '/app/router/Router.php';
require_once dirname(__DIR__) . '/app/router/routes.php';


use App\Router\Router;

$router = new Router($routes);



$router->dispatch($_SERVER['REQUEST_METHOD'],$_SERVER['REQUEST_URI']);
// header("Location: $dir");
