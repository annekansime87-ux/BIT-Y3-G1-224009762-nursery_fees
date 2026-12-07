<?php
namespace App\Controllers;

use App\Models\Fee;
use App\Models\ParentPerson;
use App\Models\Pupil;
use App\Support\View;

final class HomeController
{
    public function index(): void
    {
        View::render('home/index', [
            'title' => 'Home',
            'pupilCount' => Pupil::count(),
            'parentCount' => ParentPerson::count(),
            'feeCount' => Fee::count(),
        ]);
    }
}
