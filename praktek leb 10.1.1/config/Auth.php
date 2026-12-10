<?php
/**
 * config/Auth.php
 * Helper autentikasi dan otorisasi berbasis session (Praktikum 11).
 */
class Auth
{
    private static function ensureSession()
    {
        if (session_status() === PHP_SESSION_NONE && !headers_sent()) {
            session_start();
        }
    }

    public static function check()
    {
        self::ensureSession();
        return !empty($_SESSION['logged_in']);
    }

    public static function user()
    {
        self::ensureSession();
        return $_SESSION['user'] ?? null;
    }

    public static function requireLogin($loginUrl = null)
    {
        if (!self::check()) {
            $target = $loginUrl ?? (defined('BASE_URL') ? BASE_URL . 'page=login' : './app.php?page=login');
            header('Location: ' . $target);
            exit;
        }
    }

    public static function requireRole($role, $loginUrl = null)
    {
        self::requireLogin($loginUrl);
        $user = self::user();
        if (($user['role'] ?? '') !== $role) {
            http_response_code(403);
            echo '<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8"><title>403 Forbidden</title>';
            echo '<style>body{font-family:Arial,sans-serif;background:#f4f6f8;padding:40px;text-align:center;}';
            echo '.box{max-width:480px;margin:auto;background:#fff;padding:24px;border:1px solid #ef9a9a;border-radius:6px;color:#b71c1c;}</style></head>';
            echo '<body><div class="box"><h2>403 — Akses Ditolak</h2><p>Anda tidak memiliki hak akses ke halaman ini.</p>';
            echo '<p><a href="' . htmlspecialchars(defined('BASE_URL') ? BASE_URL . 'page=dashboard' : './app.php?page=dashboard', ENT_QUOTES, 'UTF-8') . '">Kembali ke Dashboard</a></p></div></body></html>';
            exit;
        }
    }
}
