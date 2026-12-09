<?php
require_once __DIR__ . '/../../core/Controller.php';
require_once __DIR__ . '/../../core/helpers.php';
require_once __DIR__ . '/../models/Enquiry.php';

class EnquiryController extends Controller
{
    public function create(): void
    {
        require_login();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect('index.php?route=browse');
        if (!verify_csrf($_POST['csrf_token'] ?? null)) { set_flash('error','Invalid CSRF.'); redirect('index.php?route=browse'); }

        $carId   = (int)($_POST['car_id'] ?? 0);
        $name    = clean($_POST['buyer_name'] ?? '');
        $phone   = clean($_POST['buyer_phone'] ?? '');
        $message = clean($_POST['message'] ?? '');

        $errors = [];
        if ($carId <= 0) $errors[] = 'Invalid car.';
        if ($name === '') $errors[] = 'Name is required.';
        if (!preg_match('/^[0-9+\-\s]{7,20}$/', $phone)) $errors[] = 'Valid phone required.';
        if (strlen($message) < 5) $errors[] = 'Message too short.';

        if ($errors) {
            set_flash('error', implode(' ', $errors));
            redirect('index.php?route=car_details&id=' . $carId);
        }

        $u = current_user();
        (new Enquiry())->create($carId, $u['user_id'], $name, $phone, $message);
        set_flash('success', 'Enquiry sent successfully.');
        redirect('index.php?route=car_details&id=' . $carId);
    }

    public function sellerList(): void
    {
        require_role('seller');
        $u = current_user();
        $list = (new Enquiry())->bySeller($u['user_id']);
        $this->view('seller/enquiries', ['enquiries' => $list], 'My Enquiries');
    }

    public function buyerList(): void
    {
        require_role('buyer');
        $u = current_user();
        $list = (new Enquiry())->byBuyer($u['user_id']);
        $this->view('buyer/my_enquiries', ['enquiries' => $list], 'My Enquiries');
    }
}