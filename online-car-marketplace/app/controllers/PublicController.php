<?php
require_once __DIR__ . '/../../core/Controller.php';
require_once __DIR__ . '/../../core/helpers.php';
require_once __DIR__ . '/../models/Car.php';
require_once __DIR__ . '/../models/Enquiry.php';

class PublicController extends Controller
{
    public function home(): void
    {
        $cars = array_slice((new Car())->allWithSeller(), 0, 6);
        $this->view('public/home', ['cars' => $cars], 'Online Car Marketplace');
    }
    public function about(): void   { $this->view('public/about', [], 'About Us'); }
    public function contact(): void { $this->view('public/contact', [], 'Contact'); }

    public function buyerDashboard(): void
    {
        require_role('buyer');
        $u    = current_user();
        $list = (new Enquiry())->byBuyer($u['user_id']);
        $this->view('buyer/dashboard', ['enquiries' => $list], 'Buyer Dashboard');
    }
}