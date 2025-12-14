<?php

namespace App\Middlewares;

interface Middleware{
    public function intercept($req,callable $next);
}