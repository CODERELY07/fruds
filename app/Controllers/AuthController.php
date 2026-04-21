<?php

namespace App\Controllers;

use App\Helpers\AuthHelper;
use App\Models\User;
use App\Helpers\Security;

class AuthController {

    public function login() {
        AuthHelper::guestOnly();
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            if (!Security::verifyCSRF()) {
                exit("Invalid CSRF token");
            }

            $email = filter_var(trim($_POST['email']), FILTER_VALIDATE_EMAIL);
            $password = $_POST['password'] ?? '';

            if (!$email || empty($password)) {
                die("Invalid email or password format");
            }

            $userModel = new User();
            $user = $userModel->findByEmail($email);

            if ($user && password_verify($password, $user->password)) {

                session_regenerate_id(true);

                $_SESSION['user_id'] = $user->id;
                $_SESSION['user_name'] = $user->name;
                $_SESSION['user_role'] = $user->role;

                header("Location: " . BASE_URL . "/dashboard");
                exit;

            } else {
                die("Invalid email or password.");
            }
        }

        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));

        require_once "../views/login.view.php";
    }

    public function logout() {

        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $_SESSION = [];

        // Destroy session
        session_destroy();

        header("Location: " . BASE_URL . "/login");
        exit;
    }
}