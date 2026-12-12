<?php

namespace App;

use PDO;
use PDOException;

class Database
{
    public static function connect(): PDO
    {
        try {
            return new PDO('mysql:host=127.0.0.1;dbname=todo_app;charset=utf8mb4', 'root', '', [
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            ]);
        } catch (PDOException $e) {
            http_response_code(500);
            exit('Geen verbinding met de database');
        }
    }
}
