<?php

namespace App\Router;

require_once __DIR__ . '/Request.php';
require_once __DIR__ . '/Response.php';
require_once dirname(__DIR__) . '/middlewares/AuthMiddleware.php';
require_once dirname(__DIR__) . '/middlewares/MiddlewareInterface.php';
require_once dirname(__DIR__) . '/di/Module.php';
require_once dirname(__DIR__) . '/utils/Helper.php';

use App\Di\Module;
use App\Request;
use App\Response;
use Helper;

class Route
{
    private array $routes = [];

    private Request $request;
    private Response $response;
    private Module $module;

    public function __construct()
    {
        $this->request = new Request();
        $this->response = new Response();
        $this->module = new Module();
    }

    public function get(string $root, array $array, array $middlewares = [])
    {
        $this->addRoute(method: "GET", root: $root, middlewares: $middlewares, array: $array);
    }

    public function post(string $root, array $array, $middlewares = [])
    {
        $this->addRoute(method: 'POST', root: $root, middlewares: $middlewares, array: $array);
    }


    private function addRoute(string $method, string $root, array $array, $middlewares)
    {
        $this->routes[$method][$root] = [$middlewares, $array];
    }
    public function resolve()
    {
        $method = $this->request->getMethod();
        $baseRoot = '/' . basename($this->request->getPath());

        $class = $this->routes[$method][$baseRoot][1][0] ?? null;
        $classMethod = $this->routes[$method][$baseRoot][1][1] ?? null;
        $middlewares = $this->routes[$method][$baseRoot][0] ?? null;
        // echo '<pre>';
        // var_dump($this->routes[$method][$baseRoot][0]);
        // echo "</pre>";
        if (!$class) {
            $this->response->setResponseCode(404);
            $this->response->redirect("notfound");
        }
        $nameSpace = explode('\\', $class);
        $controller = ('provide' . end($nameSpace));

        if(!count($middlewares)) {
            call_user_func([$this->module->$controller(),$classMethod]);
            
        }
        
        Helper::reduceArray(
            middlewares: $middlewares,
            final: fn ()=> $this->module->$controller()->$classMethod()
        );
        // 
    }
    // function printAll(){
    //     echo "<pre>";
    //     var_dump($this->routes[$_SERVER['REQUEST_METHOD']]['/' . basename($this->request->getPath())]);
    //     echo "</pre>";
    // }
}
