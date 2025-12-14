<?php

namespace App\Models;

use UnexpectedValueException;

class User {
    private int $id;
    private string $fullName;
    private string $email;
    private string $password;
    public function __construct(
        string $name,
        string $email,
        string $password,

    ){
        $e = "";
        if(!$name || strlen($name)<2) $e += "Invalid name";
        if(!$name || strlen($name)<2) $e += "Invalid name";
        $this->fullName = $name;
        $this->email = $email;
        $this->password = $password;
    }

    public function getName(){
        return $this->fullName;
    }

    public function getEmail(){
        return $this->email;
    }
    public function getPassword(){
        return $this->password;
    }

}