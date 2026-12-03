<?php
declare(strict_types=1);

session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax', 'secure' => !empty($_SERVER['HTTPS'])]);
session_start();

define('BASE', rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\'));

/** Escape output (XSS protection). */
function e(?string $s): string { return htmlspecialchars((string)$s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }

function url(string $page = 'cars', string $action = 'index', array $q = []): string
{
    return BASE . '/index.php?' . http_build_query(['page' => $page, 'action' => $action] + $q);
}
function asset(string $p): string
{
    $file = __DIR__ . '/../public/assets/' . $p;
    $version = is_file($file) ? filemtime($file) : false;
    return BASE . '/assets/' . $p . ($version !== false ? '?v=' . $version : '');
}

function redirect(string $page, string $action = 'index', array $q = []): never
{
    header('Location: ' . url($page, $action, $q));
    exit;
}

/* ---------- CSRF ---------- */
function csrf_token(): string
{
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));
    return $_SESSION['csrf'];
}
function csrf_field(): string { return '<input type="hidden" name="csrf" value="' . e(csrf_token()) . '">'; }
function verify_csrf(): void
{
    $expected = $_SESSION['csrf'] ?? '';
    $sent = $_POST['csrf'] ?? '';
    if (!is_string($expected) || $expected === '' || !is_string($sent) || $sent === '' || !hash_equals($expected, $sent)) {
        http_response_code(403);
        exit('Security check failed (invalid CSRF token). Go back, reload the page and try again.');
    }
}
function require_post(): void
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); exit('POST required.'); }
    verify_csrf();
}

/* ---------- Flash messages ---------- */
function flash(string $type, string $msg): void { $_SESSION['flash'][] = [$type, $msg]; }
function take_flash(): array { $f = $_SESSION['flash'] ?? []; unset($_SESSION['flash']); return $f; }

/* ---------- Auth ---------- */
function current_user(): ?array { return $_SESSION['user'] ?? null; }
function is_role(string ...$roles): bool { $u = current_user(); return $u && in_array($u['role'], $roles, true); }
function require_login(): array
{
    $u = current_user();
    if (!$u) { flash('error', 'Please log in to continue.'); redirect('auth', 'login'); }
    return $u;
}
function require_role(string ...$roles): array
{
    $u = require_login();
    if (!in_array($u['role'], $roles, true)) { http_response_code(403); render('error', ['code' => 403, 'msg' => 'You are not allowed to do that.']); exit; }
    return $u;
}

/* ---------- Views ---------- */
function render(string $view, array $data = []): void
{
    extract($data, EXTR_SKIP);
    $file = __DIR__ . '/views/' . $view . '.php';
    ob_start();
    require $file;
    $content = ob_get_clean();
    require __DIR__ . '/views/layout/main.php';
}
function not_found(): never { http_response_code(404); render('error', ['code' => 404, 'msg' => 'That page or record does not exist.']); exit; }

/* ---------- Input helpers ---------- */
function post(string $k): string { $v = $_POST[$k] ?? ''; return is_string($v) ? trim($v) : ''; }
function money(float|string $n): string { return 'RWF ' . number_format((float)$n, 0, '.', ','); }
function old(array $src, string $k, string $default = ''): string { return e((string)($src[$k] ?? $default)); }

/** Validate and save an uploaded car photo. Returns filename, null (none uploaded) or throws. */
function save_image(array $file): ?string
{
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) return null;
    if ($file['error'] !== UPLOAD_ERR_OK) throw new RuntimeException('Photo upload failed. Try again.');
    if ($file['size'] > 2 * 1024 * 1024) throw new RuntimeException('Photo must be 2 MB or smaller.');
    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
    $ext = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'][$mime] ?? null;
    if (!$ext) throw new RuntimeException('Photo must be a JPG, PNG or WebP image.');
    $cfg = require __DIR__ . '/config.php';
    if (!is_dir($cfg['upload_dir'])) mkdir($cfg['upload_dir'], 0755, true);
    $name = bin2hex(random_bytes(12)) . '.' . $ext;
    if (!move_uploaded_file($file['tmp_name'], $cfg['upload_dir'] . '/' . $name)) throw new RuntimeException('Could not store the photo.');
    return $name;
}
function delete_image(?string $name): void
{
    if (!$name) return;
    $cfg = require __DIR__ . '/config.php';
    $p = $cfg['upload_dir'] . '/' . basename($name);
    if (is_file($p)) unlink($p);
}

function car_image_src(array $c): ?string
{
    if (!empty($c['image'])) {
        $image = str_replace('\\', '/', $c['image']);
        if (str_starts_with($image, 'assets/')) return BASE . '/' . $image;
        if (str_starts_with($image, 'demo-cars/')) return BASE . '/assets/images/' . $image;
        return BASE . '/uploads/' . $image;
    }
    $demoPhotos = [
        'Toyota RAV4' => 'sample-suv.jpg',
        'Toyota Corolla' => 'sample-panamera.jpg',
        'Suzuki Swift' => 'sample-hatchback.jpg',
        'Honda CR-V' => 'sample-suv.jpg',
        'Nissan X-Trail' => 'sample-suv.jpg',
        'Mazda Demio' => 'sample-hatchback.jpg',
        'Hyundai Tucson' => 'sample-suv.jpg',
        'Toyota Land Cruiser Prado' => 'sample-suv.jpg',
    ];
    $listing = $c['make'] . ' ' . $c['model'];
    return isset($demoPhotos[$listing]) ? BASE . '/assets/images/demo-cars/' . $demoPhotos[$listing] : null;
}

function err(array $errors, string $k): string { return isset($errors[$k]) ? '<small class="err" role="alert">' . e($errors[$k]) . '</small>' : ''; }
function post_form(string $page, string $action, array $q, string $label, string $class = 'btn', string $confirm = '', array $hidden = []): string
{
    $h = '';
    foreach ($hidden as $k => $v) $h .= '<input type="hidden" name="' . e($k) . '" value="' . e((string)$v) . '">';
    return '<form method="post" action="' . e(url($page, $action, $q)) . '" class="inline"' . ($confirm ? ' data-confirm="' . e($confirm) . '"' : '') . '>'
        . csrf_field() . $h . '<button type="submit" class="' . e($class) . '">' . e($label) . '</button></form>';
}
function status_badge(string $s): string { return '<span class="badge b-' . e($s) . '">' . e($s) . '</span>'; }
function car_image(array $c, string $cls = 'thumb'): string
{
    $src = car_image_src($c);
    $isDemo = empty($c['image']) || str_starts_with(str_replace('\\', '/', $c['image']), 'demo-cars/');
    if ($src !== null) return '<img class="' . $cls . '" src="' . e($src) . '" alt="' . e(($isDemo ? 'Illustrative photo for ' : '') . $c['make'] . ' ' . $c['model']) . '" loading="lazy">';
    return '<div class="' . $cls . ' noimg" role="img" aria-label="No photo">' . e(strtoupper(substr($c['make'], 0, 2))) . '</div>';
}
