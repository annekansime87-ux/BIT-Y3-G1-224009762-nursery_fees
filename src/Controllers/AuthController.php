<?php
namespace App\Controllers;

use App\Models\User;
use App\Support\Csrf;
use App\Support\Flash;
use App\Support\View;

final class AuthController
{
    public function loginForm(): void
    {
        View::render('auth/login', [
            'title' => 'Login',
            'error' => Flash::get('error'),
        ]);
    }

    public function login(): void
    {
        Csrf::requireToken();
        $email = trim((string) ($_POST['email'] ?? ''));
        $password = (string) ($_POST['password'] ?? '');
        $user = User::findByEmail($email);

        if (!$user || !password_verify($password, (string) $user['password_hash'])) {
            Flash::set('error', 'Invalid email or password.');
            header('Location: ' . View::url('/login'), true, 303);
            exit;
        }

        session_regenerate_id(true);
        $_SESSION['user'] = [
            'id' => (int) $user['user_id'],
            'username' => $user['username'],
            'email' => $user['email'],
            'role' => $user['role'],
        ];
        header('Location: ' . View::url('/dashboard'), true, 303);
    }

    public function registerForm(): void
    {
        View::render('auth/register', [
            'title' => 'Register',
            'errors' => Flash::get('errors') ?? [],
        ]);
    }

    public function register(): void
    {
        Csrf::requireToken();
        $username = trim((string) ($_POST['username'] ?? ''));
        $email = trim((string) ($_POST['email'] ?? ''));
        $password = (string) ($_POST['password'] ?? '');
        $errors = [];

        if (strlen($username) < 3) $errors[] = 'Username must be at least 3 characters.';
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Enter a valid email address.';
        if (strlen($password) < 8) $errors[] = 'Password must be at least 8 characters.';
        if (User::findByUsername($username)) $errors[] = 'That username is already in use.';
        if (User::findByEmail($email)) $errors[] = 'That email is already in use.';

        if ($errors) {
            $_SESSION['_old'] = $_POST;
            Flash::set('errors', $errors);
            header('Location: ' . View::url('/register'), true, 303);
            exit;
        }

        User::create([
            'username' => $username,
            'email' => $email,
            'password_hash' => password_hash($password, PASSWORD_DEFAULT),
            'role' => 'admin',
        ]);

        Flash::set('error', 'Registration successful. Please login.');
        header('Location: ' . View::url('/login'), true, 303);
    }

    public function logout(): void
    {
        session_unset();
        session_destroy();
        header('Location: ' . View::url('/login'), true, 303);
    }
}
