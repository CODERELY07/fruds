<?php

namespace App\Helpers;

class AuthHelper {
    /**
     * Protects a route. If the user isn't logged in, redirect to login.
     */
    public static function auth() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (!isset($_SESSION['user_id'])) {
            header("Location: /fruds/public/login");
            exit;
        }
    }

    /**
     * Role-based protection.
     */
    public static function adminOnly() {
        self::auth(); // First, ensure they are logged in

        if ($_SESSION['user_role'] !== 'admin') {
            die("Access Denied: Admins Only.");
        }
    }
    public static function guestOnly() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (isset($_SESSION['user_id'])) {
            header("Location: /fruds/public/dashboard");
            exit;
        }
    }
}