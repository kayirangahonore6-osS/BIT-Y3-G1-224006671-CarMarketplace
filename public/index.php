<?php
declare(strict_types=1);

// Front controller: index.php?page=cars&action=show&id=1
require __DIR__ . '/../app/Database.php';
require __DIR__ . '/../app/helpers.php';
foreach (glob(__DIR__ . '/../app/models/*.php') as $f) require $f;
foreach (glob(__DIR__ . '/../app/controllers/*.php') as $f) require $f;

header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: DENY');
header("Content-Security-Policy: default-src 'self'; img-src 'self' data:; style-src 'self'; script-src 'self'");

$routes = [
    'cars' => CarController::class, 'auth' => AuthController::class, 'enquiries' => EnquiryController::class,
    'reports' => ReportController::class, 'admin' => AdminController::class, 'api' => ApiController::class,
];
$page   = (string)($_GET['page'] ?? 'cars');
$action = (string)($_GET['action'] ?? 'index');

if (!isset($routes[$page]) || !preg_match('/^[a-z_]+$/', $action)) not_found();
$class = $routes[$page];
$controller = new $class();
if (!method_exists($controller, $action) || !(new ReflectionMethod($controller, $action))->isPublic()) not_found();

try {
    $controller->$action();
} catch (PDOException $ex) {
    error_log($ex->getMessage());
    http_response_code(500);
    render('error', ['code' => 500, 'msg' => 'Database error. Check app/config.php and that schema.sql was imported.']);
}
