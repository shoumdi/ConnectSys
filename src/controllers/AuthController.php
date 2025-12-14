<?php

namespace App\Controllers;

require_once __DIR__ . "/Controller.php";

use App\Services\AuthService;
use Controller;

class AuthController extends Controller
{

    private AuthService $service;

    public function __construct(AuthService $service)
    {
        $this->service = $service;
    }


    public function showLogin()
    {
        require_once dirname(__DIR__) . "/views/pages/login.php";
    }
    public function showSignup()
    {
        require_once dirname(__DIR__) . "/views/pages/signup.php";
    }

    public function register()
    {
        $email = $_POST['femail'] ?? '';
        $password = $_POST['fpassword'] ?? '';
        $name = $_POST['fname'] ?? '';

        if (!$email || !$password || !$name) {
            http_response_code(400);
            echo "Email and password are required.";
            return;
        }

        if ($this->service->register($name, $email, $password)) {
            header("Location: /views/page/home.php");
            exit;
        }

        http_response_code(401);
        echo "This email already exists";
    }

    public function login()
    {
        $email = $_POST['email'] ?? '';
        $password = $_POST['password'] ?? '';

        if (!$email || !$password) {
            http_response_code(400);
            echo "Email and password are required.";
            return;
        }

        if ($this->service->login($email, $password)) {
            header("Location: /connectsys/public/home");
            exit;
        }

        http_response_code(401);
        echo "Invalid credentials.";
    }


    public function logout()
    {
        header("Location: /connectsys/public/login");
    }
}
