<?php
declare(strict_types=1);

final class Car
{
    /** Search available cars. Filters: q, make, min_price, max_price, year_from. */
    public static function search(array $f, int $page, int $perPage): array
    {
        $where = ["c.status = 'available'"]; $p = [];
        if (($f['q'] ?? '') !== '')           { $where[] = '(c.make LIKE ? OR c.model LIKE ?)'; $p[] = '%' . $f['q'] . '%'; $p[] = '%' . $f['q'] . '%'; }
        if (($f['make'] ?? '') !== '')        { $where[] = 'c.make = ?'; $p[] = $f['make']; }
        if (($f['min_price'] ?? '') !== '')   { $where[] = 'c.price >= ?'; $p[] = (float)$f['min_price']; }
        if (($f['max_price'] ?? '') !== '')   { $where[] = 'c.price <= ?'; $p[] = (float)$f['max_price']; }
        if (($f['year_from'] ?? '') !== '')   { $where[] = 'c.year >= ?'; $p[] = (int)$f['year_from']; }
        $w = implode(' AND ', $where);
        $total = (int)Database::run("SELECT COUNT(*) FROM cars c WHERE $w", $p)->fetchColumn();
        $offset = max(0, ($page - 1) * $perPage);
        // LIMIT/OFFSET are cast to int, so safe to inline (MySQL needs literals with native prepares)
        $rows = Database::run("SELECT c.*, u.username AS seller FROM cars c JOIN users u ON u.user_id = c.seller_id
                               WHERE $w ORDER BY c.created_at DESC, c.car_id DESC LIMIT " . (int)$perPage . ' OFFSET ' . (int)$offset, $p)->fetchAll();
        return ['rows' => $rows, 'total' => $total];
    }

    public static function makes(): array
    { return Database::run("SELECT DISTINCT make FROM cars WHERE status = 'available' ORDER BY make")->fetchAll(PDO::FETCH_COLUMN); }

    public static function find(int $id): ?array
    {
        return Database::run('SELECT c.*, u.username AS seller FROM cars c JOIN users u ON u.user_id = c.seller_id WHERE c.car_id = ?', [$id])->fetch() ?: null;
    }

    public static function bySeller(int $sellerId): array
    {
        return Database::run('SELECT c.*, (SELECT COUNT(*) FROM enquiries e WHERE e.car_id = c.car_id AND e.status = \'new\') AS new_enquiries
                              FROM cars c WHERE c.seller_id = ? ORDER BY c.created_at DESC', [$sellerId])->fetchAll();
    }

    public static function all(): array
    { return Database::run('SELECT c.*, u.username AS seller FROM cars c JOIN users u ON u.user_id = c.seller_id ORDER BY c.created_at DESC')->fetchAll(); }

    public static function create(array $d): int
    {
        Database::run('INSERT INTO cars (seller_id, make, model, year, price, mileage, status, description, image) VALUES (?,?,?,?,?,?,?,?,?)',
            [$d['seller_id'], $d['make'], $d['model'], $d['year'], $d['price'], $d['mileage'], $d['status'], $d['description'] ?: null, $d['image'] ?? null]);
        return (int)Database::pdo()->lastInsertId();
    }

    public static function update(int $id, array $d): void
    {
        Database::run('UPDATE cars SET make=?, model=?, year=?, price=?, mileage=?, status=?, description=?, image=? WHERE car_id=?',
            [$d['make'], $d['model'], $d['year'], $d['price'], $d['mileage'], $d['status'], $d['description'] ?: null, $d['image'], $id]);
    }

    public static function setStatus(int $id, string $status): void { Database::run('UPDATE cars SET status = ? WHERE car_id = ?', [$status, $id]); }
    public static function delete(int $id): void { Database::run('DELETE FROM cars WHERE car_id = ?', [$id]); }

    public static function stats(): array
    {
        return Database::run("SELECT (SELECT COUNT(*) FROM users) users, (SELECT COUNT(*) FROM cars) cars,
            (SELECT COUNT(*) FROM enquiries) enquiries, (SELECT COUNT(*) FROM reports WHERE status='open') open_reports")->fetch();
    }
}
