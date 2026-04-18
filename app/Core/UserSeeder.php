<?php

namespace App\Core;

use App\Core;   
use PDO;

class UserSeeder {
    public function run() {
        $db = Database::connect();

        echo "Cleaning up 'users' table...\n";
        $db->exec("DELETE FROM users");

        $users = [
            [
                'name'     => 'System Admin',
                'email'    => 'admin@fruds.dev',
                'password' => password_hash('secret123', PASSWORD_DEFAULT),
                'role'     => 'admin'
            ],
            [
                'name'     => 'Test User',
                'email'    => 'user@example.com',
                'password' => password_hash('password123', PASSWORD_DEFAULT),
                'role'     => 'user'
            ]
        ];

        $sql = "INSERT INTO users (name, email, password, role) VALUES (:name, :email, :password, :role)";
        $stmt = $db->prepare($sql);

        foreach ($users as $user) {
            $stmt->execute($user);
            echo "Inserted: " . $user['email'] . "\n";
        }

        echo "Seeding complete!\n";
    }
}