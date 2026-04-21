<?php

namespace App\Helpers;
class Security
{
    public static function verifyCSRF()
    {
         if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        return isset($_POST['csrf_token'], $_SESSION['csrf_token']) &&
               ($_SESSION['csrf_token'] === $_POST['csrf_token']);
    }
}