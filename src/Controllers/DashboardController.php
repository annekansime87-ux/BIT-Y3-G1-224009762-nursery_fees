<?php
namespace App\Controllers;

use App\Models\Fee;
use App\Models\ParentPerson;
use App\Models\Pupil;
use App\Support\View;

final class DashboardController
{
    public function index(): void
    {
        View::render('dashboard/index', [
            'title' => 'Dashboard',
            'username' => (string) ($_SESSION['user']['username'] ?? 'Admin'),
            'role' => (string) ($_SESSION['user']['role'] ?? 'admin'),
            'pupils' => Pupil::count(),
            'parents' => ParentPerson::count(),
            'fees' => Fee::count(),
            'totals' => Fee::totals(),
            'recentFees' => array_slice(Fee::all(), 0, 5),
        ]);
    }
}
