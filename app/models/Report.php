<?php
declare(strict_types=1);

final class Report
{
    public static function create(int $carId, int $userId, string $reason): void
    { Database::run('INSERT INTO reports (car_id, reported_by, reason) VALUES (?,?,?)', [$carId, $userId, $reason]); }

    public static function find(int $id): ?array
    { return Database::run('SELECT * FROM reports WHERE report_id = ?', [$id])->fetch() ?: null; }

    public static function alreadyReported(int $carId, int $userId): bool
    { return (bool)Database::run('SELECT 1 FROM reports WHERE car_id = ? AND reported_by = ?', [$carId, $userId])->fetchColumn(); }

    /** All reports (admin) or only the user's own. */
    public static function list(?int $userId): array
    {
        $sql = 'SELECT r.*, c.make, c.model, c.year, u.username AS reporter FROM reports r
                JOIN cars c ON c.car_id = r.car_id JOIN users u ON u.user_id = r.reported_by';
        $p = [];
        if ($userId !== null) { $sql .= ' WHERE r.reported_by = ?'; $p[] = $userId; }
        return Database::run($sql . ' ORDER BY r.status = \'open\' DESC, r.created_at DESC', $p)->fetchAll();
    }

    public static function updateReason(int $id, string $reason): void { Database::run('UPDATE reports SET reason = ? WHERE report_id = ?', [$reason, $id]); }
    public static function setStatus(int $id, string $status): void { Database::run('UPDATE reports SET status = ? WHERE report_id = ?', [$status, $id]); }
    public static function delete(int $id): void { Database::run('DELETE FROM reports WHERE report_id = ?', [$id]); }
}
