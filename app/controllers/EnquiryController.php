<?php
declare(strict_types=1);

final class EnquiryController
{
    /** Anyone (logged in or not) can send an enquiry about an available car. */
    public function store(): void
    {
        require_post();
        $car = Car::find((int)($_POST['car_id'] ?? 0)) ?? not_found();
        if ($car['status'] !== 'available') { flash('error', 'This car is no longer available.'); redirect('cars'); }
        [$name, $phone, $msg, $errors] = self::validate();
        if ($errors) {
            $_SESSION['enq_errors'] = $errors; $_SESSION['enq_in'] = ['buyer_name' => $name, 'buyer_phone' => $phone, 'message' => $msg];
            redirect('cars', 'show', ['id' => $car['car_id']]);
        }
        Enquiry::create((int)$car['car_id'], $name, $phone, $msg);
        flash('success', 'Enquiry sent. The seller will contact you on ' . $phone . '.');
        redirect('cars', 'show', ['id' => $car['car_id']]);
    }

    public function inbox(): void
    {
        $u = require_role('seller', 'admin');
        render('enquiries/inbox', ['items' => Enquiry::inbox($u['role'] === 'admin' ? null : $u['id']), 'title' => 'Enquiries']);
    }

    public function edit(): void
    {
        $enq = self::owned();
        render('enquiries/form', ['enq' => $enq, 'errors' => [], 'title' => 'Edit enquiry']);
    }

    public function update(): void
    {
        require_post();
        $enq = self::owned();
        [$name, $phone, $msg, $errors] = self::validate();
        if ($errors) { render('enquiries/form', ['enq' => array_merge($enq, ['buyer_name' => $name, 'buyer_phone' => $phone, 'message' => $msg]), 'errors' => $errors, 'title' => 'Edit enquiry']); return; }
        Enquiry::update((int)$enq['enquiry_id'], $name, $phone, $msg);
        flash('success', 'Enquiry updated.');
        redirect('enquiries', 'inbox');
    }

    public function mark(): void
    {
        require_post();
        $enq = self::owned();
        $s = post('status') === 'new' ? 'new' : 'handled';
        Enquiry::setStatus((int)$enq['enquiry_id'], $s);
        redirect('enquiries', 'inbox');
    }

    public function delete(): void
    {
        require_post();
        $enq = self::owned();
        Enquiry::delete((int)$enq['enquiry_id']);
        flash('success', 'Enquiry deleted.');
        redirect('enquiries', 'inbox');
    }

    private static function owned(): array
    {
        $u = require_role('seller', 'admin');
        $enq = Enquiry::find((int)($_GET['id'] ?? $_POST['id'] ?? 0)) ?? not_found();
        if ($u['role'] !== 'admin' && (int)$enq['seller_id'] !== $u['id']) { http_response_code(403); render('error', ['code' => 403, 'msg' => 'This enquiry is for another seller.']); exit; }
        return $enq;
    }

    private static function validate(): array
    {
        $name = post('buyer_name'); $phone = post('buyer_phone'); $msg = post('message'); $e = [];
        if (mb_strlen($name) < 2 || mb_strlen($name) > 100) $e['buyer_name'] = 'Enter your name (2–100 characters).';
        if (!preg_match('/^\+?[0-9 ]{9,15}$/', $phone)) $e['buyer_phone'] = 'Enter a valid phone number, e.g. 0788123456.';
        if (mb_strlen($msg) < 5 || mb_strlen($msg) > 1000) $e['message'] = 'Message must be 5–1000 characters.';
        return [$name, $phone, $msg, $e];
    }
}
