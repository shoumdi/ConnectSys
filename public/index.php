<?php

use App\Utils\Router;

require_once dirname(__DIR__) . '/src/utils/Router.php';
require_once dirname(__DIR__) . '/config/routes.php';



$router = new Router($routes);



$router->dispatch($_SERVER['REQUEST_METHOD'],$_SERVER['REQUEST_URI']);
// header("Location: $dir");
