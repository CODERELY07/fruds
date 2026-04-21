<?php

namespace App\Core;

use PDO;
use PDOException;
use Dotenv\Dotenv;

class Database {
    private static $instance = null;

    public static function connect() {
        if (self::$instance) {
            return self::$instance;
        }

        try {
            // Load .env from project root (2 levels up from app/Core)
            $dotenv = Dotenv::createImmutable(__DIR__ . '/../../');
            $dotenv->load();

            $host = $_ENV['DB_HOST'];
            $port = $_ENV['DB_PORT'];
            $db   = $_ENV['DB_NAME'];
            $user = $_ENV['DB_USER'];
            $pass = $_ENV['DB_PASS'];
            $charset = 'utf8mb4';

            // DSN with Port included
            $dsn = "mysql:host=$host;port=$port;dbname=$db;charset=$charset";

            $options = [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_OBJ,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ];

            self::$instance = new PDO($dsn, $user, $pass, $options);

            self::$instance->exec("CREATE DATABASE IF NOT EXISTS `$db`");
            
            
        } catch (PDOException $e) {
            // Log error to a file instead of showing it to users
            error_log("Connection Error: " . $e->getMessage());
            die("Could not connect to the database. Check your configuration.");
        }

        return self::$instance;
    }
}