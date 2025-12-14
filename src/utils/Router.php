<?php
namespace App\Utils;
class Router {
    private $routes = []  ;

    public function __construct($routes)
    {
        $this->routes = $routes;
    }

    public function dispatch(string $method,string $uri){
        $path = parse_url($uri,PHP_URL_PATH);
        $request = str_replace('/connectsys/public', '', $path);
        if(!isset($this->routes[$method][$request])){
            http_response_code(404);
            require_once dirname(__DIR__) . "/views/pages/notfound.php";
            return;
        }
        // echo $request;
        [$middlewares,$controller, $methodName] = $this->routes[$method][$request];
        $controller->$methodName();
    }
}