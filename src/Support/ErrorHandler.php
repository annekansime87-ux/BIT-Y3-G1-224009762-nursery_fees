<?php
namespace App\Support;

use Throwable;

final class ErrorHandler
{
    public static function register(): void
    {
        ini_set('display_errors', '0');
        set_exception_handler(function (Throwable $exception): void {
            http_response_code(500);
            $path = View::requestPath();
            if (str_starts_with($path, '/api/')) {
                Response::json(['ok' => false, 'error' => 'Server error'], 500);
            }
            echo '<main class="container"><h1>Something went wrong</h1><p>Please try again later.</p></main>';
        });
    }
}
