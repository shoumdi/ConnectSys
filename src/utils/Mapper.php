<?php

use App\Models\User;

class Mapper{

    public static function toUser(array $row){
        return new User(
            (int) $row['id'],
            $row['fullname'],
            $row['email'],
            $row['pass']
        );
    }
}