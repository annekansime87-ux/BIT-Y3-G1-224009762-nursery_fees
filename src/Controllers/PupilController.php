<?php
namespace App\Controllers;

use App\Models\ParentPerson;
use App\Models\Pupil;
use App\Support\Csrf;
use App\Support\Flash;
use App\Support\View;

final class PupilController
{
    public function index(): void
    {
        View::render('pupils/index', [
            'title' => 'Pupils',
            'pupils' => Pupil::all(trim((string) ($_GET['q'] ?? ''))),
            'success' => Flash::get('success'),
        ]);
    }

    public function form(): void
    {
        $id = (int) ($_GET['id'] ?? 0);
        $pupil = $id ? Pupil::find($id) : null;
        if ($id && !$pupil) {
            http_response_code(404);
            exit('Pupil not found');
        }

        View::render('pupils/form', [
            'title' => $pupil ? 'Edit pupil' : 'New pupil',
            'pupil' => $pupil,
            'parents' => ParentPerson::all(),
            'errors' => Flash::get('errors') ?? [],
        ]);
        Flash::clearOld();
    }

    public function save(): void
    {
        Csrf::requireToken();
        $id = (int) ($_POST['pupil_id'] ?? 0);
        $data = [
            'full_name' => trim((string) ($_POST['full_name'] ?? '')),
            'dob' => trim((string) ($_POST['dob'] ?? '')),
            'class_name' => trim((string) ($_POST['class_name'] ?? '')),
            'parent_id' => (int) ($_POST['parent_id'] ?? 0),
        ];
        $errors = [];
        if (strlen($data['full_name']) < 3) $errors[] = 'Pupil name must be at least 3 characters.';
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $data['dob'])) $errors[] = 'Enter a valid date of birth.';
        if ($data['class_name'] === '') $errors[] = 'Choose a class.';
        if ($data['parent_id'] <= 0) $errors[] = 'Choose a parent.';

        if ($errors) {
            $_SESSION['_old'] = $_POST;
            Flash::set('errors', $errors);
            header('Location: ' . View::url($id ? "/pupils/edit?id={$id}" : '/pupils/new'), true, 303);
            exit;
        }

        if ($id) {
            Pupil::update($id, $data);
            Flash::set('success', 'Pupil updated.');
        } else {
            Pupil::create($data);
            Flash::set('success', 'Pupil created.');
        }
        header('Location: ' . View::url('/pupils'), true, 303);
    }

    public function delete(): void
    {
        Csrf::requireToken();
        Pupil::delete((int) ($_POST['pupil_id'] ?? 0));
        Flash::set('success', 'Pupil deleted.');
        header('Location: ' . View::url('/pupils'), true, 303);
    }
}
