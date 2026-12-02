<?php
require_once __DIR__ . '/../../core/Controller.php';
require_once __DIR__ . '/../../core/helpers.php';
require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../models/Car.php';
require_once __DIR__ . '/../models/Enquiry.php';
require_once __DIR__ . '/../models/Report.php';

class AdminController extends Controller
{
    private function guard(): void
    {
        require_role('admin');
    }

    public function dashboard(): void
    {
        $this->guard();
        $userModel    = new User();
        $carModel     = new Car();
        $enquiryModel = new Enquiry();
        $reportModel  = new Report();

        $stats = [
            'users'        => $userModel->count(),
            'cars'         => $carModel->count(),
            'enquiries'    => $enquiryModel->count(),
            'reports'      => $reportModel->count(),
            'pending'      => $reportModel->countByStatus('pending'),
            'reviewed'     => $reportModel->countByStatus('reviewed'),
            'resolved'     => $reportModel->countByStatus('resolved'),
        ];

        $this->view('admin/dashboard', ['stats' => $stats], 'Admin Dashboard');
    }

    public function users(): void
    {
        $this->guard();
        $users = (new User())->all();
        $this->view('admin/users', ['users' => $users], 'Manage Users');
    }

    public function updateUser(): void
    {
        $this->guard();
        if (!verify_csrf($_POST['csrf_token'] ?? null)) { set_flash('error','Invalid CSRF.'); redirect('index.php?route=admin_users'); }

        $id       = (int)($_POST['user_id'] ?? 0);
        $username = clean($_POST['username'] ?? '');
        $email    = clean($_POST['email'] ?? '');
        $role     = $_POST['role'] ?? 'buyer';

        if (!in_array($role, ['admin','seller','buyer'], true)) {
            set_flash('error', 'Invalid role.');
            redirect('index.php?route=admin_users');
        }
        (new User())->update($id, $username, $email, $role);
        set_flash('success', 'User updated.');
        redirect('index.php?route=admin_users');
    }

    public function deleteUser(): void
    {
        $this->guard();
        if (!verify_csrf($_POST['csrf_token'] ?? null)) { set_flash('error','Invalid CSRF.'); redirect('index.php?route=admin_users'); }
        $id = (int)($_POST['user_id'] ?? 0);
        if ($id === current_user()['user_id']) {
            set_flash('error', 'You cannot delete yourself.');
            redirect('index.php?route=admin_users');
        }
        (new User())->delete($id);
        set_flash('success', 'User deleted.');
        redirect('index.php?route=admin_users');
    }

    public function cars(): void
    {
        $this->guard();
        $cars = (new Car())->allWithSeller();
        $this->view('admin/cars', ['cars' => $cars], 'Manage Cars');
    }

    public function updateCar(): void
    {
        $this->guard();
        if (!verify_csrf($_POST['csrf_token'] ?? null)) { set_flash('error','Invalid CSRF.'); redirect('index.php?route=admin_cars'); }
        $id     = (int)($_POST['car_id'] ?? 0);
        $status = $_POST['status'] ?? 'available';
        if (!in_array($status, ['available','sold','pending'], true)) {
            set_flash('error', 'Invalid status.');
            redirect('index.php?route=admin_cars');
        }
        // Update just the status quickly
        $carModel = new Car();
        $car = $carModel->findById($id);
        if (!$car) { set_flash('error','Car not found.'); redirect('index.php?route=admin_cars'); }
        $car['status'] = $status;
        $carModel->update($id, $car);
        set_flash('success', 'Car updated.');
        redirect('index.php?route=admin_cars');
    }

    public function deleteCar(): void
    {
        $this->guard();
        if (!verify_csrf($_POST['csrf_token'] ?? null)) { set_flash('error','Invalid CSRF.'); redirect('index.php?route=admin_cars'); }
        (new Car())->delete((int)($_POST['car_id'] ?? 0));
        set_flash('success', 'Car deleted.');
        redirect('index.php?route=admin_cars');
    }

    public function enquiries(): void
    {
        $this->guard();
        $enquiries = (new Enquiry())->all();
        $this->view('admin/enquiries', ['enquiries' => $enquiries], 'Manage Enquiries');
    }

    public function deleteEnquiry(): void
    {
        $this->guard();
        if (!verify_csrf($_POST['csrf_token'] ?? null)) { set_flash('error','Invalid CSRF.'); redirect('index.php?route=admin_enquiries'); }
        (new Enquiry())->delete((int)($_POST['enquiry_id'] ?? 0));
        set_flash('success', 'Enquiry deleted.');
        redirect('index.php?route=admin_enquiries');
    }

    public function reports(): void
    {
        $this->guard();
        $reports = (new Report())->all();
        $this->view('admin/reports', ['reports' => $reports], 'Manage Reports');
    }

    public function updateReport(): void
    {
        $this->guard();
        if (!verify_csrf($_POST['csrf_token'] ?? null)) { set_flash('error','Invalid CSRF.'); redirect('index.php?route=admin_reports'); }
        $id     = (int)($_POST['report_id'] ?? 0);
        $status = $_POST['status'] ?? 'pending';
        if (!in_array($status, ['pending','reviewed','resolved'], true)) {
            set_flash('error','Invalid status.');
            redirect('index.php?route=admin_reports');
        }
        (new Report())->updateStatus($id, $status);
        set_flash('success', 'Report updated.');
        redirect('index.php?route=admin_reports');
    }

    public function deleteReport(): void
    {
        $this->guard();
        if (!verify_csrf($_POST['csrf_token'] ?? null)) { set_flash('error','Invalid CSRF.'); redirect('index.php?route=admin_reports'); }
        (new Report())->delete((int)($_POST['report_id'] ?? 0));
        set_flash('success', 'Report deleted.');
        redirect('index.php?route=admin_reports');
    }
}