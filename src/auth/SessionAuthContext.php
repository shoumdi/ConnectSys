<?php
namespace App\Auth;

require_once __DIR__ . "/AuthContext.php";

use App\Auth\AuthContext;

class SessionAuthContext implements AuthContext{

    public function __construct()
    {
        session_start();
    }

    public function isAuthentitcated(): bool
    {
        return isset($_SESSION['user_id']);
        // return true;
    }

    public function userId(): ?int
    {
        return $_SESSION['user_id'] ?? null;
    }
}