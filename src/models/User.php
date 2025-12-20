<?php

namespace App\Models;

use UnexpectedValueException;

class User {
    private ?int $id;
    private string $fullName;
    private string $email;
    private string $password;
    public function __construct(
        ?int $id,
        string $fullname,
        string $email,
        string $password,

    ){
        $this->id = $id;
        $this->fullName = $fullname;
        $this->email = $email;
        $this->password = $password;
    }

    public function getId():?int{
        return $this->id;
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