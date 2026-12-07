<?php
namespace App\Controllers;

use App\Models\Fee;
use App\Support\Response;

final class ApiController
{
    public function fees(): void
    {
        $search = trim((string) ($_GET['q'] ?? ''));
        $status = trim((string) ($_GET['status'] ?? ''));
        Response::json([
            'ok' => true,
            'data' => ['fees' => Fee::all($search, $status)],
        ]);
    }
}
