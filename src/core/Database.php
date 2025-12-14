<?php
namespace App\Core;

use PDO;

class Database {
    public static $instance = null;
    private PDO $pdo;

    private function __construct()
    {
        $config = require dirname(__DIR__,2) . '/config/database.php';
        $dsn = "mysql:host={$config['host']};dbname={$config['dbname']};charset=utf8";

        $this->pdo = new PDO($dsn,$config['user'],$config['pass'],
            [PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION]);
    }

    public static function instance(){
        if(self::$instance === null)
            self::$instance = new Database();
        return self::$instance->pdo;
    }
}