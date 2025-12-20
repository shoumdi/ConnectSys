<?php
namespace App\Controllers;

use App\Services\UserService;

class UserController {
    
    private UserService $userService;

    public function __construct(UserService $service)
    {
        $this->userService = $service;
    }

    public function showHome(){
        $homeData = $this->userService->getHomeData();
        require_once dirname(__DIR__) . "/views/pages/home.php";

    }

    public function showProfile(){
                $homeData = $this->userService->getHomeData();

        require_once dirname(__DIR__) . "/views/pages/profile.php";
    }

    public function showContacts(){
                $homeData = $this->userService->getHomeData();

        require_once dirname(__DIR__) . "/views/pages/contacts.php";

    }
    public function addContact(){

        $this->userService->addContact();

    }

    public function update(){
        $this->userService->addContact();
    }
    
     public function delete(){
        $this->userService->addContact();
    }
}