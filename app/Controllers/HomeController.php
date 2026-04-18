<?php

namespace App\Controllers;

use App\Core\Database;

class HomeController {
    public function index() {
        require_once "../views/home.view.php";
    }

    public function search() {
        $trackingId = $_GET['id'] ?? '';
        
        if (empty($trackingId)) {
            header("Location: /");
            exit;
        }

        $db = Database::connect();
        $stmt = $db->prepare("SELECT * FROM repairs WHERE tracking_id = ?");
        $stmt->execute([$trackingId]);
        $repair = $stmt->fetch();

        require_once "../views/home.view.php";
    }
}