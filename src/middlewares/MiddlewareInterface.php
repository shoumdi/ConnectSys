<?php

namespace App\Middlewares;

interface MiddlewareInterface{
    public function intercept(callable $next);
}