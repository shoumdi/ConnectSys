<?php

namespace App\Domain\Entities;

class Contact {
    private int $id;
    private string $fullName;
    private string $phone;
    private string $adress;

    public function __construct(
        int $id,
        string $name,
        string $phone,
        string $adress
    )
    {
        $this->id = $id;
        $this->fullName = $name;
        $this->phone = $phone;
        $this->adress = $adress;
    }
}