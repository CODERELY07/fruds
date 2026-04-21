<?php

    namespace App\Models;
    use App\Core\Database;
    class Repair{

        public function getAll() {
            $db = Database::connect();
            $stmt = $db->prepare("SELECT * FROM repairs");
            $stmt->execute();
            return $stmt->fetchAll();
        }
        
        public function findById($id){
            $db = Database::connect();
            $stmt = $db->prepare("SELECT * FROM repairs WHERE id = ?");
            $stmt->execute([$id]);
            return $stmt->fetch();
        }
    }