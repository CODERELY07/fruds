<?php

namespace App\Controllers;

use App\Helpers\AuthHelper; 

class DashboardController {
    public function index() {
        AuthHelper::auth(); 

        $name = $_SESSION['user_name'];
   
        $title = "Dashboard";

        ob_start();
         require_once "../views/dashboard.view.php";
        $content = ob_get_clean();
        require_once "../views/layouts/main.php";
    }

    public function adminPanel() {
        // Use this for pages only you (the admin) should see
        AuthHelper::adminOnly();

        echo "Welcome to the secret admin settings!";
    }
}