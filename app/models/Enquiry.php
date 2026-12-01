<?php
declare(strict_types=1);

final class Enquiry
{
    public static function create(int $carId, string $name, string $phone, string $message): int
    {
        Database::run('INSERT INTO enquiries (car_id, buyer_name, buyer_phone, message) VALUES (?,?,?,?)', [$carId, $name, $phone, $message]);
        return (int)Database::pdo()->lastInsertId();
    }

    public static function find(int $id): ?array
    {
        return Database::run('SELECT e.*, c.seller_id, c.make, c.model, c.year FROM enquiries e JOIN cars c ON c.car_id = e.car_id WHERE e.enquiry_id = ?', [$id])->fetch() ?: null;
    }

    /** Inbox for a seller; pass null seller to list everything (admin). */
    public static function inbox(?int $sellerId): array
    {
        $sql = 'SELECT e.*, c.make, c.model, c.year, c.seller_id FROM enquiries e JOIN cars c ON c.car_id = e.car_id';
        $p = [];
        if ($sellerId !== null) { $sql .= ' WHERE c.seller_id = ?'; $p[] = $sellerId; }
        return Database::run($sql . ' ORDER BY e.status = \'new\' DESC, e.created_at DESC', $p)->fetchAll();
    }

    public static function update(int $id, string $name, string $phone, string $message): void
    { Database::run('UPDATE enquiries SET buyer_name=?, buyer_phone=?, message=? WHERE enquiry_id=?', [$name, $phone, $message, $id]); }

    public static function setStatus(int $id, string $status): void { Database::run('UPDATE enquiries SET status = ? WHERE enquiry_id = ?', [$status, $id]); }
    public static function delete(int $id): void { Database::run('DELETE FROM enquiries WHERE enquiry_id = ?', [$id]); }
}
