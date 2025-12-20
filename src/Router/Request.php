<?php
namespace App;

class Request {
    
    public function getMethod(){
        return $_SERVER['REQUEST_METHOD'];
    }

    public function getPath(){
        return parse_url($_SERVER['REQUEST_URI'],PHP_URL_PATH);
    }
}