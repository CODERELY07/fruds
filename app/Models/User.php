<?php
    namespace App\Models;

    use App\Core\Database;

    class User {
        public function getAll() {
            $db = Database::connect();
            $stmt = $db->prepare("SELECT * FROM users");
            $stmt->execute();
            return $stmt->fetchAll();
        }
        
        public function findByEmail($email) {
            $db = Database::connect();
            $stmt = $db->prepare("SELECT * FROM users WHERE email = ?");
            $stmt->execute([$email]);
            return $stmt->fetch(); 
        }
    }