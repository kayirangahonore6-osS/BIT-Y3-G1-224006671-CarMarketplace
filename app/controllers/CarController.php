<?php
declare(strict_types=1);

final class CarController
{
    public function index(): void
    {
        $cfg = require __DIR__ . '/../config.php';
        $f = self::filters();
        $page = max(1, (int)($_GET['p'] ?? 1));
        $res = Car::search($f, $page, $cfg['per_page']);
        render('cars/index', ['cars' => $res['rows'], 'total' => $res['total'], 'page' => $page, 'pages' => max(1, (int)ceil($res['total'] / $cfg['per_page'])),
            'f' => $f, 'makes' => Car::makes(), 'title' => 'Browse cars']);
    }

    public function show(): void
    {
        $car = Car::find((int)($_GET['id'] ?? 0)) ?? not_found();
        $u = current_user();
        $owner = $u && ($u['id'] === (int)$car['seller_id'] || $u['role'] === 'admin');
        if ($car['status'] === 'hidden' && !$owner) not_found();
        $reported = $u ? Report::alreadyReported((int)$car['car_id'], $u['id']) : false;
        render('cars/show', ['car' => $car, 'owner' => $owner, 'reported' => $reported, 'errors' => $_SESSION['enq_errors'] ?? [], 'in' => $_SESSION['enq_in'] ?? [],
            'title' => $car['year'] . ' ' . $car['make'] . ' ' . $car['model']]);
        unset($_SESSION['enq_errors'], $_SESSION['enq_in']);
    }

    public function mine(): void
    {
        $u = require_role('seller', 'admin');
        render('cars/mine', ['cars' => Car::bySeller($u['id']), 'title' => 'My listings']);
    }

    public function create(): void
    {
        require_role('seller', 'admin');
        render('cars/form', ['car' => ['status' => 'available'], 'errors' => [], 'mode' => 'create', 'title' => 'List a car']);
    }

    public function store(): void
    {
        $u = require_role('seller', 'admin');
        require_post();
        [$d, $errors] = self::validate();
        if (!$errors) {
            try { $d['image'] = save_image($_FILES['image'] ?? []); } catch (RuntimeException $ex) { $errors['image'] = $ex->getMessage(); }
        }
        if ($errors) { render('cars/form', ['car' => $d, 'errors' => $errors, 'mode' => 'create', 'title' => 'List a car']); return; }
        $d['seller_id'] = $u['id'];
        $id = Car::create($d);
        flash('success', 'Listing published.');
        redirect('cars', 'show', ['id' => $id]);
    }

    public function edit(): void
    {
        $car = self::ownedCar();
        render('cars/form', ['car' => $car, 'errors' => [], 'mode' => 'edit', 'title' => 'Edit listing']);
    }

    public function update(): void
    {
        require_post();
        $car = self::ownedCar();
        [$d, $errors] = self::validate();
        $d['image'] = $car['image'];
        if (!$errors) {
            try {
                $new = save_image($_FILES['image'] ?? []);
                if ($new) { delete_image($car['image']); $d['image'] = $new; }
            } catch (RuntimeException $ex) { $errors['image'] = $ex->getMessage(); }
        }
        if ($errors) { $d['car_id'] = $car['car_id']; render('cars/form', ['car' => $d, 'errors' => $errors, 'mode' => 'edit', 'title' => 'Edit listing']); return; }
        Car::update((int)$car['car_id'], $d);
        flash('success', 'Listing updated.');
        redirect('cars', 'show', ['id' => $car['car_id']]);
    }

    public function status(): void
    {
        require_post();
        $car = self::ownedCar();
        $s = post('status');
        if (!in_array($s, ['available', 'sold', 'hidden'], true)) not_found();
        Car::setStatus((int)$car['car_id'], $s);
        flash('success', 'Status changed to ' . $s . '.');
        redirect('cars', 'mine');
    }

    public function delete(): void
    {
        require_post();
        $car = self::ownedCar();
        delete_image($car['image']);
        Car::delete((int)$car['car_id']);
        flash('success', 'Listing deleted.');
        redirect('cars', is_role('admin') ? 'index' : 'mine');
    }

    /** Loads the car from the request and makes sure the current user may modify it. */
    private static function ownedCar(): array
    {
        $u = require_role('seller', 'admin');
        $id = (int)($_GET['id'] ?? $_POST['id'] ?? 0);
        $car = Car::find($id) ?? not_found();
        if ($u['role'] !== 'admin' && (int)$car['seller_id'] !== $u['id']) { http_response_code(403); render('error', ['code' => 403, 'msg' => 'This is not your listing.']); exit; }
        return $car;
    }

    private static function filters(): array
    {
        $g = fn(string $k) => is_string($_GET[$k] ?? null) ? trim($_GET[$k]) : '';
        $f = ['q' => $g('q'), 'make' => $g('make'), 'min_price' => $g('min_price'), 'max_price' => $g('max_price'), 'year_from' => $g('year_from')];
        foreach (['min_price', 'max_price', 'year_from'] as $k) if ($f[$k] !== '' && !ctype_digit($f[$k])) $f[$k] = '';
        return $f;
    }

    private static function validate(): array
    {
        $d = ['make' => post('make'), 'model' => post('model'), 'year' => post('year'), 'price' => post('price'), 'mileage' => post('mileage'),
              'status' => post('status') ?: 'available', 'description' => post('description')];
        $e = [];
        if ($d['make'] === '' || mb_strlen($d['make']) > 50) $e['make'] = 'Make is required (max 50 characters).';
        if ($d['model'] === '' || mb_strlen($d['model']) > 50) $e['model'] = 'Model is required (max 50 characters).';
        if (!ctype_digit($d['year']) || (int)$d['year'] < 1980 || (int)$d['year'] > (int)date('Y') + 1) $e['year'] = 'Enter a year between 1980 and ' . ((int)date('Y') + 1) . '.';
        if (!is_numeric($d['price']) || (float)$d['price'] <= 0 || (float)$d['price'] > 9999999999) $e['price'] = 'Enter a price greater than 0.';
        if (!ctype_digit($d['mileage']) || (int)$d['mileage'] > 2000000) $e['mileage'] = 'Mileage must be a whole number (km).';
        if (!in_array($d['status'], ['available', 'sold', 'hidden'], true)) $e['status'] = 'Invalid status.';
        if (mb_strlen($d['description']) > 2000) $e['description'] = 'Keep the description under 2000 characters.';
        return [$d, $e];
    }
}
