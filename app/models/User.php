<?php
declare(strict_types=1);

final class User
{
    public static function find(int $id): ?array
    { return Database::run('SELECT * FROM users WHERE user_id = ?', [$id])->fetch() ?: null; }

    public static function findByLogin(string $login): ?array
    { return Database::run('SELECT * FROM users WHERE email = ? OR username = ? LIMIT 1', [$login, $login])->fetch() ?: null; }

    public static function exists(string $username, string $email, int $exceptId = 0): array
    {
        $r = Database::run('SELECT username, email FROM users WHERE (username = ? OR email = ?) AND user_id <> ?', [$username, $email, $exceptId])->fetchAll();
        return $r;
    }

    public static function create(string $username, string $email, string $password, string $role): int
    {
        Database::run('INSERT INTO users (username, email, password_hash, role) VALUES (?,?,?,?)',
            [$username, $email, password_hash($password, PASSWORD_DEFAULT), $role]);
        return (int)Database::pdo()->lastInsertId();
    }

    public static function update(int $id, string $username, string $email, ?string $newPassword = null, ?string $role = null): void
    {
        Database::run('UPDATE users SET username = ?, email = ? WHERE user_id = ?', [$username, $email, $id]);
        if ($newPassword) Database::run('UPDATE users SET password_hash = ? WHERE user_id = ?', [password_hash($newPassword, PASSWORD_DEFAULT), $id]);
        if ($role) Database::run('UPDATE users SET role = ? WHERE user_id = ?', [$role, $id]);
    }

    public static function delete(int $id): void { Database::run('DELETE FROM users WHERE user_id = ?', [$id]); }

    public static function all(): array
    {
        return Database::run('SELECT u.*, (SELECT COUNT(*) FROM cars c WHERE c.seller_id = u.user_id) AS car_count
                              FROM users u ORDER BY u.created_at DESC')->fetchAll();
    }
}
