<?php
namespace App\Auth;

interface AuthContext{
    public function isAuthentitcated():bool;
    public function userId():?int;
}