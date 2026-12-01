<?php
declare(strict_types=1);

final class ReportController
{
    public function create(): void
    {
        $u = require_login();
        $car = Car::find((int)($_GET['car_id'] ?? 0)) ?? not_found();
        self::guard($car, $u);
        render('reports/form', ['car' => $car, 'report' => ['reason' => ''], 'errors' => [], 'mode' => 'create', 'title' => 'Report listing']);
    }

    public function store(): void
    {
        require_post();
        $u = require_login();
        $car = Car::find((int)($_POST['car_id'] ?? 0)) ?? not_found();
        self::guard($car, $u);
        $reason = post('reason');
        if (mb_strlen($reason) < 10 || mb_strlen($reason) > 500) {
            render('reports/form', ['car' => $car, 'report' => ['reason' => $reason], 'errors' => ['reason' => 'Explain the problem in 10–500 characters.'], 'mode' => 'create', 'title' => 'Report listing']);
            return;
        }
        Report::create((int)$car['car_id'], $u['id'], $reason);
        flash('success', 'Thanks. An admin will review your report.');
        redirect('reports', 'mine');
    }

    public function mine(): void
    {
        $u = require_login();
        render('reports/list', ['items' => Report::list($u['id']), 'admin' => false, 'title' => 'My reports']);
    }

    public function edit(): void
    {
        $rep = self::mineOpen();
        render('reports/form', ['car' => Car::find((int)$rep['car_id']), 'report' => $rep, 'errors' => [], 'mode' => 'edit', 'title' => 'Edit report']);
    }

    public function update(): void
    {
        require_post();
        $rep = self::mineOpen();
        $reason = post('reason');
        if (mb_strlen($reason) < 10 || mb_strlen($reason) > 500) {
            render('reports/form', ['car' => Car::find((int)$rep['car_id']), 'report' => array_merge($rep, ['reason' => $reason]), 'errors' => ['reason' => 'Explain the problem in 10–500 characters.'], 'mode' => 'edit', 'title' => 'Edit report']);
            return;
        }
        Report::updateReason((int)$rep['report_id'], $reason);
        flash('success', 'Report updated.');
        redirect('reports', 'mine');
    }

    public function delete(): void
    {
        require_post();
        $u = require_login();
        $rep = Report::find((int)($_POST['id'] ?? 0)) ?? not_found();
        if ($u['role'] !== 'admin' && ((int)$rep['reported_by'] !== $u['id'] || $rep['status'] !== 'open')) { http_response_code(403); render('error', ['code' => 403, 'msg' => 'You can only withdraw your own open reports.']); exit; }
        Report::delete((int)$rep['report_id']);
        flash('success', 'Report removed.');
        redirect('reports', $u['role'] === 'admin' ? 'review' : 'mine');
    }

    /** Admin: list and resolve every report. */
    public function review(): void
    {
        require_role('admin');
        render('reports/list', ['items' => Report::list(null), 'admin' => true, 'title' => 'Review reports']);
    }

    public function resolve(): void
    {
        require_role('admin');
        require_post();
        $rep = Report::find((int)($_POST['id'] ?? 0)) ?? not_found();
        $s = post('status');
        if (!in_array($s, ['open', 'reviewed', 'dismissed'], true)) not_found();
        Report::setStatus((int)$rep['report_id'], $s);
        if (post('hide_car') === '1') Car::setStatus((int)$rep['car_id'], 'hidden');
        flash('success', 'Report marked ' . $s . '.');
        redirect('reports', 'review');
    }

    private static function guard(array $car, array $u): void
    {
        if ((int)$car['seller_id'] === $u['id']) { flash('error', 'You cannot report your own listing.'); redirect('cars', 'show', ['id' => $car['car_id']]); }
        if (Report::alreadyReported((int)$car['car_id'], $u['id'])) { flash('error', 'You already reported this listing.'); redirect('reports', 'mine'); }
    }

    private static function mineOpen(): array
    {
        $u = require_login();
        $rep = Report::find((int)($_GET['id'] ?? $_POST['id'] ?? 0)) ?? not_found();
        if ((int)$rep['reported_by'] !== $u['id'] || $rep['status'] !== 'open') { http_response_code(403); render('error', ['code' => 403, 'msg' => 'Only your own open reports can be edited.']); exit; }
        return $rep;
    }
}
