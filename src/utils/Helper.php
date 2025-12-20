<?php

class Helper
{


    public static function reduceArray($middlewares, $final)
    {
        $i = 0;
        array_reduce($middlewares, function($object, $middleware) use ($i,$final) {
            return $middleware->intercept(($i++ > 0) ? $middleware : $final);
        });
    }
}
