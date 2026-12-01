<?php
declare(strict_types=1);

final class AuthController
{
    public function register(): void
    {
        if (current_user()) redirect('cars');
        $errors = []; $in = [];
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            verify_csrf();
            $in = ['username' => post('username'), 'email' => strtolower(post('email')), 'role' => post('role')];
            $pw = (string)($_POST['password'] ?? ''); $pw2 = (string)($_POST['password2'] ?? '');
            $errors = self::validateAccount($in['username'], $in['email']);
            if (!in_array($in['role'], ['buyer', 'seller'], true)) $errors['role'] = 'Choose buyer or seller.';
            if (strlen($pw) < 8 || !preg_match('/[A-Za-z]/', $pw) || !preg_match('/\d/', $pw)) $errors['password'] = 'Use at least 8 characters with a letter and a number.';
            if ($pw !== $pw2) $errors['password2'] = 'Passwords do not match.';
            if (!$errors) {
                foreach (User::exists($in['username'], $in['email']) as $row) {
                    if (strcasecmp($row['username'], $in['username']) === 0) $errors['username'] = 'That username is taken.';
                    if (strcasecmp($row['email'], $in['email']) === 0) $errors['email'] = 'That email is already registered.';
                }
            }
            if (!$errors) {
                User::create($in['username'], $in['email'], $pw, $in['role']);
                flash('success', 'Account created. You can log in now.');
                redirect('auth', 'login');
            }
        }
        render('auth/register', ['errors' => $errors, 'in' => $in, 'title' => 'Create account']);
    }

    public function login(): void
    {
        if (current_user()) redirect('cars');
        $error = null;
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            verify_csrf();
            $locked = ($_SESSION['lock_until'] ?? 0) > time();
            $login = post('login'); $pw = (string)($_POST['password'] ?? '');
            if ($locked) {
                $error = 'Too many failed attempts. Wait a minute and try again.';
            } else {
                $u = $login !== '' ? User::findByLogin($login) : null;
                if ($u && password_verify($pw, $u['password_hash'])) {
                    session_regenerate_id(true);
                    $_SESSION['user'] = ['id' => (int)$u['user_id'], 'username' => $u['username'], 'role' => $u['role']];
                    unset($_SESSION['fails'], $_SESSION['lock_until']);
                    flash('success', 'Welcome back, ' . $u['username'] . '.');
                    redirect($u['role'] === 'admin' ? 'admin' : 'cars');
                }
                $_SESSION['fails'] = ($_SESSION['fails'] ?? 0) + 1;
                if ($_SESSION['fails'] >= 5) { $_SESSION['lock_until'] = time() + 60; $_SESSION['fails'] = 0; }
                $error = 'Wrong username/email or password.';
            }
        }
        render('auth/login', ['error' => $error, 'title' => 'Log in']);
    }

    public function logout(): void
    {
        require_post();
        $_SESSION = [];
        session_destroy();
        session_start();
        flash('success', 'You are logged out.');
        redirect('cars');
    }

    public function profile(): void
    {
        $me = require_login();
        $user = User::find($me['id']) ?? not_found();
        $errors = [];
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            verify_csrf();
            $username = post('username'); $email = strtolower(post('email'));
            $pw = (string)($_POST['password'] ?? '');
            $errors = self::validateAccount($username, $email);
            if ($pw !== '' && (strlen($pw) < 8 || !preg_match('/[A-Za-z]/', $pw) || !preg_match('/\d/', $pw))) $errors['password'] = 'Use at least 8 characters with a letter and a number.';
            if (!$errors) {
                foreach (User::exists($username, $email, $me['id']) as $row) {
                    if (strcasecmp($row['username'], $username) === 0) $errors['username'] = 'That username is taken.';
                    if (strcasecmp($row['email'], $email) === 0) $errors['email'] = 'That email is already registered.';
                }
            }
            if (!$errors) {
                User::update($me['id'], $username, $email, $pw ?: null);
                $_SESSION['user']['username'] = $username;
                flash('success', 'Profile updated.');
                redirect('auth', 'profile');
            }
            $user = array_merge($user, ['username' => $username, 'email' => $email]);
        }
        render('auth/profile', ['user' => $user, 'errors' => $errors, 'title' => 'My profile']);
    }

    public function delete_account(): void
    {
        require_post();
        $me = require_login();
        if ($me['role'] === 'admin') { flash('error', 'Admin accounts cannot be deleted here.'); redirect('auth', 'profile'); }
        foreach (Car::bySeller($me['id']) as $c) delete_image($c['image']);
        User::delete($me['id']);
        $_SESSION = []; session_destroy(); session_start();
        flash('success', 'Your account and listings were deleted.');
        redirect('cars');
    }

    public static function validateAccount(string $username, string $email): array
    {
        $e = [];
        if (!preg_match('/^[A-Za-z0-9_]{3,30}$/', $username)) $e['username'] = '3–30 characters: letters, numbers, underscore.';
        if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 120) $e['email'] = 'Enter a valid email address.';
        return $e;
    }
}
