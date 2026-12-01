<?php
declare(strict_types=1);

final class AdminController
{
    public function index(): void
    {
        require_role('admin');
        render('admin/dashboard', ['stats' => Car::stats(), 'title' => 'Admin dashboard']);
    }

    public function users(): void
    {
        require_role('admin');
        render('admin/users', ['users' => User::all(), 'title' => 'Manage users']);
    }

    public function user_edit(): void
    {
        require_role('admin');
        $user = User::find((int)($_GET['id'] ?? 0)) ?? not_found();
        render('admin/user_form', ['user' => $user, 'errors' => [], 'title' => 'Edit user']);
    }

    public function user_update(): void
    {
        $me = require_role('admin');
        require_post();
        $user = User::find((int)($_POST['id'] ?? 0)) ?? not_found();
        $username = post('username'); $email = strtolower(post('email')); $role = post('role');
        $errors = AuthController::validateAccount($username, $email);
        if (!in_array($role, ['admin', 'seller', 'buyer'], true)) $errors['role'] = 'Invalid role.';
        if ((int)$user['user_id'] === $me['id'] && $role !== 'admin') $errors['role'] = 'You cannot remove your own admin role.';
        if (!$errors) {
            foreach (User::exists($username, $email, (int)$user['user_id']) as $row) {
                if (strcasecmp($row['username'], $username) === 0) $errors['username'] = 'That username is taken.';
                if (strcasecmp($row['email'], $email) === 0) $errors['email'] = 'That email is already registered.';
            }
        }
        if ($errors) { render('admin/user_form', ['user' => array_merge($user, ['username' => $username, 'email' => $email, 'role' => $role]), 'errors' => $errors, 'title' => 'Edit user']); return; }
        User::update((int)$user['user_id'], $username, $email, null, $role);
        flash('success', 'User updated.');
        redirect('admin', 'users');
    }

    public function user_delete(): void
    {
        $me = require_role('admin');
        require_post();
        $id = (int)($_POST['id'] ?? 0);
        if ($id === $me['id']) { flash('error', 'You cannot delete your own account.'); redirect('admin', 'users'); }
        $user = User::find($id) ?? not_found();
        foreach (Car::bySeller($id) as $c) delete_image($c['image']);
        User::delete((int)$user['user_id']);
        flash('success', 'User deleted.');
        redirect('admin', 'users');
    }

    public function cars(): void
    {
        require_role('admin');
        render('admin/cars', ['cars' => Car::all(), 'title' => 'All listings']);
    }
}
