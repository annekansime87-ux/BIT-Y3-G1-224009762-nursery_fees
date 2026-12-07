<?php
namespace App\Controllers;

use App\Models\ParentPerson;
use App\Support\Csrf;
use App\Support\Flash;
use App\Support\View;

final class ParentController
{
    public function index(): void
    {
        View::render('parents/index', [
            'title' => 'Parents',
            'parents' => ParentPerson::all(trim((string) ($_GET['q'] ?? ''))),
            'success' => Flash::get('success'),
        ]);
    }

    public function form(): void
    {
        $id = (int) ($_GET['id'] ?? 0);
        $parent = $id ? ParentPerson::find($id) : null;
        if ($id && !$parent) {
            http_response_code(404);
            exit('Parent not found');
        }

        View::render('parents/form', [
            'title' => $parent ? 'Edit parent' : 'New parent',
            'parent' => $parent,
            'errors' => Flash::get('errors') ?? [],
        ]);
        Flash::clearOld();
    }

    public function save(): void
    {
        Csrf::requireToken();
        $id = (int) ($_POST['parent_id'] ?? 0);
        $data = [
            'full_name' => trim((string) ($_POST['full_name'] ?? '')),
            'phone' => trim((string) ($_POST['phone'] ?? '')),
            'email' => trim((string) ($_POST['email'] ?? '')),
        ];
        $errors = [];
        if (strlen($data['full_name']) < 3) $errors[] = 'Parent name must be at least 3 characters.';
        if (strlen($data['phone']) < 7) $errors[] = 'Enter a valid phone number.';
        if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) $errors[] = 'Enter a valid email address.';

        if ($errors) {
            $_SESSION['_old'] = $_POST;
            Flash::set('errors', $errors);
            header('Location: ' . View::url($id ? "/parents/edit?id={$id}" : '/parents/new'), true, 303);
            exit;
        }

        if ($id) {
            ParentPerson::update($id, $data);
            Flash::set('success', 'Parent updated.');
        } else {
            ParentPerson::create($data);
            Flash::set('success', 'Parent created.');
        }
        header('Location: ' . View::url('/parents'), true, 303);
    }

    public function delete(): void
    {
        Csrf::requireToken();
        try {
            ParentPerson::delete((int) ($_POST['parent_id'] ?? 0));
            Flash::set('success', 'Parent deleted.');
        } catch (\PDOException $exception) {
            Flash::set('success', 'Parent could not be deleted because pupils are linked to it.');
        }
        header('Location: ' . View::url('/parents'), true, 303);
    }
}
