<?php
namespace App\Core;

final class Middleware
{
    public static function requireAuth(): void
    {
        if (empty($_SESSION['user'])) {
            header('Location: ' . APP_BASE . '/login');
            exit;
        }
    }

    public static function requireAdmin(): void
    {
        self::requireAuth();
        if (($_SESSION['user']['role'] ?? '') !== 'admin') {
            http_response_code(403);
            echo 'Acces refuse';
            exit;
        }
    }
}

