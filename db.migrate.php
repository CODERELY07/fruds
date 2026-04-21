<?php

require_once __DIR__ . '/vendor/autoload.php';

use App\Core\Database;

$db = Database::connect();

try {

    $db->exec("DROP TABLE IF EXISTS repairs");
    $db->exec("DROP TABLE IF EXISTS users");

    $db->exec("
        CREATE TABLE users (
            id INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(100),
            email VARCHAR(100) UNIQUE,
            password VARCHAR(255),
            role VARCHAR(50),
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )
    ");

    $db->exec("
        CREATE TABLE repairs (
            id INT AUTO_INCREMENT PRIMARY KEY,
            tracking_id VARCHAR(20) NOT NULL,
            customer_name VARCHAR(100) NOT NULL,
            phone_number VARCHAR(20) NOT NULL,  
            device_type VARCHAR(100) NOT NULL,
            prob_description TEXT NOT NULL,
            qr_code TEXT NULL,
            device_model VARCHAR(100) NOT NULL,
            status ENUM('pending','in-progress','complete') DEFAULT 'pending',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )
    ");

    echo "Tables dropped and recreated successfully.\n";

} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}