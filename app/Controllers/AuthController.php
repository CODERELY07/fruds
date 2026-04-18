<?php

namespace App\Controllers;

use App\Models\User;

class AuthController {

    public function login() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = trim($_POST['email']);
            $password = $_POST['password'];

            $userModel = new User();
            $user = $userModel->findByEmail($email);

            if ($user && password_verify($password, $user->password)) {
                if (session_status() === PHP_SESSION_NONE) {
                    session_start();
                }
                
                $_SESSION['user_id'] = $user->id;
                $_SESSION['user_name'] = $user->name;
                $_SESSION['user_role'] = $user->role;

                // FIX: Use the BASE_URL constant
                header("Location: " . BASE_URL . "/dashboard");
                exit;
            } else {
                die("Invalid email or password.");
            }
        }
        require_once "../views/login.view.php";
    }

    public function logout() {
        // Start session if not already started to access session data
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        // Clear all session variables
        $_SESSION = [];

        // Destroy the actual session file on the server
        session_destroy();

        // Redirect to login using your global constant
        header("Location: " . \BASE_URL . "/login");
        exit;
    }
}