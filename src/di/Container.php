<?php
namespace App\Di;

use Exception;

class Container{
    protected $bindings = [];
    
    public function set(string $name,callable $resolver){
        $this->bindings[$name] = $resolver;
    }

    public function get($name) {
        if (isset($this->bindings[$name])) {
            return $this->bindings[$name]($this);
        }
        return null;
    }
}