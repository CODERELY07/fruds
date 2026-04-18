<?php

namespace App\Controllers;

use App\Helpers\AuthHelper; // 1. Import the helper

class DashboardController {
    public function index() {
        // 2. Call the helper at the very top of the method
        AuthHelper::auth(); 

        // 3. If they passed the guard, show the view
        $name = $_SESSION['user_name'];
        require_once "../views/dashboard.view.php";
    }

    public function adminPanel() {
        // Use this for pages only you (the admin) should see
        AuthHelper::adminOnly();

        echo "Welcome to the secret admin settings!";
    }
}