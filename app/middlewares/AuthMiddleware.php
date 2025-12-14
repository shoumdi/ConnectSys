<?php

namespace App\Middlewares;

class AuthMiddleware implements Middleware{

    public function intercept($req, callable $next)
    {
        if($req) exit;
        $next();
    }
}