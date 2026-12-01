<?php
declare(strict_types=1);

/** JSON endpoints used by the live search (fetch). */
final class ApiController
{
    public function search(): void
    {
        $cfg = require __DIR__ . '/../config.php';
        $g = fn(string $k) => is_string($_GET[$k] ?? null) ? trim($_GET[$k]) : '';
        $f = ['q' => $g('q'), 'make' => $g('make'), 'min_price' => $g('min_price'), 'max_price' => $g('max_price'), 'year_from' => $g('year_from')];
        foreach (['min_price', 'max_price', 'year_from'] as $k) if ($f[$k] !== '' && !ctype_digit($f[$k])) $f[$k] = '';
        $page = max(1, (int)($_GET['p'] ?? 1));
        try {
            $res = Car::search($f, $page, $cfg['per_page']);
        } catch (PDOException $ex) {
            error_log($ex->getMessage());
            self::json(['ok' => false, 'error' => 'Search is unavailable right now.'], 500);
        }
        $items = array_map(fn($c) => [
            'id' => (int)$c['car_id'], 'title' => $c['year'] . ' ' . $c['make'] . ' ' . $c['model'], 'price' => money($c['price']),
            'mileage' => number_format((int)$c['mileage']) . ' km', 'seller' => $c['seller'], 'image' => car_image_src($c),
            'url' => url('cars', 'show', ['id' => $c['car_id']]),
        ], $res['rows']);
        self::json(['ok' => true, 'total' => $res['total'], 'page' => $page, 'pages' => max(1, (int)ceil($res['total'] / $cfg['per_page'])), 'items' => $items]);
    }

    private static function json(array $data, int $code = 200): never
    {
        http_response_code($code);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        exit;
    }
}
