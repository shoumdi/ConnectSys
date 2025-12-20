<?php

namespace App\Domain\Entities;

class Contact {
    private int $id;
    private string $fullName;
    private string $phone;
    private string $email;

    public function __construct(
        int $id,
        string $name,
        string $phone,
        string $email
    )
    {
        $this->id = $id;
        $this->fullName = $name;
        $this->phone = $phone;
        $this->email = $email;
    }


    public function getEmail(){
        return $this->email;
    }

    public function getFullName(){
        return $this->fullName;

    }public function getPhone(){
        return $this->phone;
    }

}