<?php
namespace App\Support;

final class View
{
    public static function url(string $path = '/'): string
    {
        $basePath = self::basePath();
        $path = '/' . ltrim($path, '/');

        if (str_starts_with($path, '/assets/')) {
            $documentRoot = realpath((string) ($_SERVER['DOCUMENT_ROOT'] ?? ''));
            $publicRoot = realpath(dirname(__DIR__, 2) . '/public');
            $assetPath = $documentRoot === $publicRoot ? $path : '/public' . $path;

            return $basePath . $assetPath;
        }

        [$route, $query] = array_pad(explode('?', $path, 2), 2, null);
        $url = $basePath . '/index.php?route=' . rawurlencode($route);

        return $query === null ? $url : $url . '&' . $query;
    }

    public static function basePath(): string
    {
        $scriptName = str_replace('\\', '/', (string) ($_SERVER['SCRIPT_NAME'] ?? ''));
        $directory = str_replace('\\', '/', dirname($scriptName));
        return $directory === '/' || $directory === '.' ? '' : rtrim($directory, '/');
    }

    public static function requestPath(): string
    {
        $route = $_GET['route'] ?? null;
        $path = is_string($route)
            ? $route
            : (parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/');
        $basePath = self::basePath();

        if ($basePath !== '' && ($path === $basePath || str_starts_with($path, $basePath . '/'))) {
            $path = substr($path, strlen($basePath)) ?: '/';
        }

        return $path;
    }

    public static function render(string $template, array $data = []): void
    {
        extract($data, EXTR_SKIP);
        require __DIR__ . '/../Views/layouts/header.php';
        require __DIR__ . '/../Views/' . $template . '.php';
        require __DIR__ . '/../Views/layouts/footer.php';
    }

    public static function escape(mixed $value): string
    {
        return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
    }
}
