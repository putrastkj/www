<?php

namespace App\Middleware;

class AuthMiddleware
{
    public static function auth()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        if (!isset($_SESSION['user_id'])) {
            header("Location: /login");
            exit;
        }
    }

    public static function role($role)
    {
        self::auth();
        if ($_SESSION['role'] !== $role) {
            http_response_code(403);
            die("Access Denied: Required role of {$role}");
        }
    }
}
