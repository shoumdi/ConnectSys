<?php

namespace App\Middlewares;

require_once __DIR__ . '/MiddlewareInterface.php';

use App\Auth\AuthContext;

class AuthMiddleware implements MiddlewareInterface
{
    private AuthContext $auth;

    public function __construct(AuthContext $auth)
    {
        $this->auth = $auth;
    }

    public function intercept(callable $next)
    {

        if (!$this->auth->isAuthentitcated()) {
            header("Location: /connectsys/public/login");
            exit();
        }

        $next();
    }
}
