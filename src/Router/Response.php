<?php
namespace App;

class Response {
    

    public function redirect(string $path){
        header("Location: " . $path);
    }

    public function setResponseCode(int $code){
        http_response_code($code);
    }
}