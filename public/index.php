<?php


require_once dirname(__DIR__) . '/config/Routes.php';


$router->resolve($_SERVER['REQUEST_METHOD'],$_SERVER['REQUEST_URI']);
// header("Location: $dir");

// $router->printAll();