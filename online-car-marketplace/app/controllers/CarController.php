<?php
require_once __DIR__ . '/../../core/Controller.php';
require_once __DIR__ . '/../../core/helpers.php';
require_once __DIR__ . '/../models/Car.php';

class CarController extends Controller
{
    public function browse(): void
    {
        $cars = (new Car())->allWithSeller();
        $this->view('public/browse', ['cars' => $cars], 'Browse Cars');
    }

    public function details(): void
    {
        $id  = (int)($_GET['id'] ?? 0);
        $car = (new Car())->findById($id);
        if (!$car) { set_flash('error', 'Car not found.'); redirect('index.php?route=browse'); }
        $this->view('public/car_details', ['car' => $car], $car['make'] . ' ' . $car['model']);
    }

    public function sellerDashboard(): void
    {
        require_role('seller');
        $u = current_user();
        $cars = (new Car())->bySeller($u['user_id']);
        $this->view('seller/dashboard', ['cars' => $cars], 'Seller Dashboard');
    }

    public function myCars(): void
    {
        require_role('seller');
        $u = current_user();
        $cars = (new Car())->bySeller($u['user_id']);
        $this->view('seller/my_cars', ['cars' => $cars], 'My Cars');
    }

    public function showAdd(): void
    {
        require_role('seller');
        $this->view('seller/add_car', [], 'Add Car');
    }

    public function add(): void
    {
        require_role('seller');
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect('index.php?route=seller_add_car');
        if (!verify_csrf($_POST['csrf_token'] ?? null)) { set_flash('error','Invalid CSRF.'); redirect('index.php?route=seller_add_car'); }

        $data = $this->validateCarInput($_POST);
        if (isset($data['errors'])) {
            $_SESSION['errors'] = $data['errors'];
            $_SESSION['old'] = $_POST;
            redirect('index.php?route=seller_add_car');
        }
        $u = current_user();
        (new Car())->create($u['user_id'], $data);
        set_flash('success', 'Car added successfully.');
        redirect('index.php?route=seller_my_cars');
    }

    public function showEdit(): void
    {
        require_role('seller');
        $id = (int)($_GET['id'] ?? 0);
        $car = (new Car())->findById($id);
        if (!$car) { set_flash('error','Car not found.'); redirect('index.php?route=seller_my_cars'); }
        if ($car['seller_id'] !== current_user()['user_id']) {
            set_flash('error','You cannot edit another seller\'s car.');
            redirect('index.php?route=seller_my_cars');
        }
        $this->view('seller/edit_car', ['car' => $car], 'Edit Car');
    }

    public function edit(): void
    {
        require_role('seller');
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect('index.php?route=seller_my_cars');
        if (!verify_csrf($_POST['csrf_token'] ?? null)) { set_flash('error','Invalid CSRF.'); redirect('index.php?route=seller_my_cars'); }

        $id = (int)($_POST['car_id'] ?? 0);
        $car = (new Car())->findById($id);
        if (!$car || $car['seller_id'] !== current_user()['user_id']) {
            set_flash('error','Unauthorized.');
            redirect('index.php?route=seller_my_cars');
        }

        $data = $this->validateCarInput($_POST);
        if (isset($data['errors'])) {
            $_SESSION['errors'] = $data['errors'];
            redirect('index.php?route=seller_edit_car&id=' . $id);
        }
        (new Car())->update($id, $data);
        set_flash('success', 'Car updated.');
        redirect('index.php?route=seller_my_cars');
    }

    public function delete(): void
    {
        require_role('seller');
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect('index.php?route=seller_my_cars');
        if (!verify_csrf($_POST['csrf_token'] ?? null)) { set_flash('error','Invalid CSRF.'); redirect('index.php?route=seller_my_cars'); }

        $id = (int)($_POST['car_id'] ?? 0);
        $car = (new Car())->findById($id);
        if (!$car || $car['seller_id'] !== current_user()['user_id']) {
            set_flash('error','Unauthorized.');
            redirect('index.php?route=seller_my_cars');
        }
        (new Car())->delete($id);
        set_flash('success', 'Car deleted.');
        redirect('index.php?route=seller_my_cars');
    }

    /** Validates common car fields; returns array with 'errors' key if invalid. */
    private function validateCarInput(array $in): array
    {
        $make    = clean($in['make'] ?? '');
        $model   = clean($in['model'] ?? '');
        $year    = (int)($in['year'] ?? 0);
        $price   = (float)($in['price'] ?? 0);
        $mileage = (int)($in['mileage'] ?? 0);
        $status  = $in['status'] ?? 'available';
        $image   = clean($in['image'] ?? '');

        $errors = [];
        if ($make === '')  $errors[] = 'Make is required.';
        if ($model === '') $errors[] = 'Model is required.';
        if ($year < 1950 || $year > (int)date('Y') + 1) $errors[] = 'Year must be between 1950 and next year.';
        if ($price <= 0)   $errors[] = 'Price must be greater than 0.';
        if ($mileage < 0)  $errors[] = 'Mileage cannot be negative.';
        if (!in_array($status, ['available','sold','pending'], true)) $errors[] = 'Invalid status.';

        if ($errors) return ['errors' => $errors];

        return compact('make','model','year','price','mileage','status','image');
    }
}