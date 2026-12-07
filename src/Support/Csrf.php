<?php
namespace App\Support;

final class Csrf
{
    public static function token(): string
    {
        if (empty($_SESSION['_csrf'])) {
            $_SESSION['_csrf'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['_csrf'];
    }

    public static function check(?string $token): bool
    {
        return is_string($token) && hash_equals($_SESSION['_csrf'] ?? '', $token);
    }

    public static function requireToken(): void
    {
        $token = $_POST['_csrf'] ?? null;
        if (!self::check($token)) {
            http_response_code(419);
            exit('Invalid CSRF token');
        }
    }
}
