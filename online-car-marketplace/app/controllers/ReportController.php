<?php
require_once __DIR__ . '/../../core/Controller.php';
require_once __DIR__ . '/../../core/helpers.php';
require_once __DIR__ . '/../models/Report.php';

class ReportController extends Controller
{
    public function create(): void
    {
        require_login();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect('index.php?route=browse');
        if (!verify_csrf($_POST['csrf_token'] ?? null)) { set_flash('error','Invalid CSRF.'); redirect('index.php?route=browse'); }

        $carId  = (int)($_POST['car_id'] ?? 0);
        $reason = clean($_POST['reason'] ?? '');

        if ($carId <= 0 || strlen($reason) < 5) {
            set_flash('error', 'Report reason is too short.');
            redirect('index.php?route=car_details&id=' . $carId);
        }

        $u = current_user();
        (new Report())->create($carId, $u['user_id'], $reason);
        set_flash('success', 'Report submitted. Thank you.');
        redirect('index.php?route=car_details&id=' . $carId);
    }
}