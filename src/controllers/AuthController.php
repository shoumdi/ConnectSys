<?php
namespace App\Controllers;

use App\Services\AuthService;
use Controller;

class AuthController extends Controller {

    private AuthService $service;

    public function __construct(AuthService $service){
        $this->service = $service;
    }


    public function showLoginPage(){

    }
    public function showSignupPage(){
        
    }
    
    public function register(){
        $email = $_POST['femail'] ?? '';
        $password = $_POST['fpassword'] ?? '';
        $name = $_POST['fname'] ?? '';

        if (!$email || !$password || !$name) {
            http_response_code(400);
            echo "Email and password are required.";
            return;
        }

        if ($this->service->register($name,$email, $password)) {
            header("Location: /views/page/home.php");
            exit;
        }

        http_response_code(401);
        echo "This email already exists";

    }

    public function login(){
        $email = $_POST['email'] ?? '';
        $password = $_POST['password'] ?? '';

        if (!$email || !$password) {
            http_response_code(400);
            echo "Email and password are required.";
            return;
        }

        if ($this->service->login($email, $password)) {
            header("Location: /dashboard.php");
            exit;
        }

        http_response_code(401);
        echo "Invalid credentials.";

    }


    public function logout(){
        
    }
}