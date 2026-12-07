<?php
declare(strict_types=1);
session_start();

require __DIR__ . '/../src/Support/autoload.php';

use App\Support\ErrorHandler;

ErrorHandler::register();

$path = \App\Support\View::requestPath();
$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

$publicRoutes = [
    '/',
    '/about',
    '/login',
    '/register',
];

if (!isset($_SESSION['user']) && !in_array($path, $publicRoutes, true)) {
    header('Location: ' . \App\Support\View::url('/login'), true, 303);
    exit;
}

match (true) {
    $path === '/' => (new \App\Controllers\HomeController())->index(),
    $path === '/about' => \App\Support\View::render('home/about', ['title' => 'About']),
    $path === '/dashboard' => (new \App\Controllers\DashboardController())->index(),
    $path === '/login' && $method === 'GET' => (new \App\Controllers\AuthController())->loginForm(),
    $path === '/login' && $method === 'POST' => (new \App\Controllers\AuthController())->login(),
    $path === '/register' && $method === 'GET' => (new \App\Controllers\AuthController())->registerForm(),
    $path === '/register' && $method === 'POST' => (new \App\Controllers\AuthController())->register(),
    $path === '/logout' => (new \App\Controllers\AuthController())->logout(),

    $path === '/pupils' => (new \App\Controllers\PupilController())->index(),
    $path === '/pupils/new' => (new \App\Controllers\PupilController())->form(),
    $path === '/pupils/edit' => (new \App\Controllers\PupilController())->form(),
    $path === '/pupils/save' && $method === 'POST' => (new \App\Controllers\PupilController())->save(),
    $path === '/pupils/delete' && $method === 'POST' => (new \App\Controllers\PupilController())->delete(),

    $path === '/parents' => (new \App\Controllers\ParentController())->index(),
    $path === '/parents/new' => (new \App\Controllers\ParentController())->form(),
    $path === '/parents/edit' => (new \App\Controllers\ParentController())->form(),
    $path === '/parents/save' && $method === 'POST' => (new \App\Controllers\ParentController())->save(),
    $path === '/parents/delete' && $method === 'POST' => (new \App\Controllers\ParentController())->delete(),

    $path === '/fees' => (new \App\Controllers\FeeController())->index(),
    $path === '/fees/new' => (new \App\Controllers\FeeController())->form(),
    $path === '/fees/edit' => (new \App\Controllers\FeeController())->form(),
    $path === '/fees/receipt' && $method === 'GET' => (new \App\Controllers\FeeController())->receipt(),
    $path === '/fees/receipt/download' && $method === 'GET' => (new \App\Controllers\FeeController())->downloadReceipt(),
    $path === '/fees/report' && $method === 'GET' => (new \App\Controllers\FeeController())->report(),
    $path === '/fees/report/preview' && $method === 'GET' => (new \App\Controllers\FeeController())->reportPreview(),
    $path === '/fees/report/view' && $method === 'GET' => (new \App\Controllers\FeeController())->viewReport(),
    $path === '/fees/report/download' && $method === 'GET' => (new \App\Controllers\FeeController())->downloadReport(),
    $path === '/fees/save' && $method === 'POST' => (new \App\Controllers\FeeController())->save(),
    $path === '/fees/delete' && $method === 'POST' => (new \App\Controllers\FeeController())->delete(),

    $path === '/api/fees' => (new \App\Controllers\ApiController())->fees(),
    default => (function (): void {
        http_response_code(404);
        echo '<main class="container"><h1>Page not found</h1><a class="button" href="' . \App\Support\View::url('/') . '">Back home</a></main>';
    })(),
};
