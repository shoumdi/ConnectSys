<?php

class HomeData{
    private ?int $userId = null ;
    private string $userName = "";

    public function __construct($userId,$userName)
    {
        $this->userId = $userId;
        $this->userName = $userName;
    }

    public function isLogged():bool{
        return  (!$this->userId) ? false : false;
    }

    public function getUserName():string{
        return $this->userName;
    }

    public function getUserId():?int{
        return $this->userId;
    }
}