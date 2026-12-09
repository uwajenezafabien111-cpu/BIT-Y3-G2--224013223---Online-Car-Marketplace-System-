<?php
require_once __DIR__ . '/../../core/Controller.php';
require_once __DIR__ . '/../../core/helpers.php';
require_once __DIR__ . '/../models/User.php';

class AuthController extends Controller
{
    public function showRegister(): void
    {
        $this->view('public/register', [], 'Register');
    }

    public function register(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect('index.php?route=register');

        if (!verify_csrf($_POST['csrf_token'] ?? null)) {
            set_flash('error', 'Invalid CSRF token.');
            redirect('index.php?route=register');
        }

        $username = clean($_POST['username'] ?? '');
        $email    = clean($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $confirm  = $_POST['confirm_password'] ?? '';
        $role     = $_POST['role'] ?? 'buyer';

        $errors = [];
        if (!preg_match('/^[A-Za-z0-9_]{3,50}$/', $username)) $errors[] = 'Username must be 3–50 letters/numbers/underscores.';
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Invalid email address.';
        if (strlen($password) < 8) $errors[] = 'Password must be at least 8 characters.';
        if ($password !== $confirm) $errors[] = 'Passwords do not match.';
        if (!in_array($role, ['seller','buyer'], true)) $errors[] = 'Invalid role.';

        $model = new User();
        if ($model->emailExists($email)) $errors[] = 'Email already registered.';
        if ($model->usernameExists($username)) $errors[] = 'Username already taken.';

        if ($errors) {
            $_SESSION['old'] = compact('username','email','role');
            $_SESSION['errors'] = $errors;
            redirect('index.php?route=register');
        }

        $model->create($username, $email, $password, $role);
        set_flash('success', 'Registration successful. Please log in.');
        redirect('index.php?route=login');
    }

    public function showLogin(): void
    {
        $this->view('public/login', [], 'Login');
    }

    public function login(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect('index.php?route=login');

        if (!verify_csrf($_POST['csrf_token'] ?? null)) {
            set_flash('error', 'Invalid CSRF token.');
            redirect('index.php?route=login');
        }

        $email    = clean($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        $model = new User();
        $user  = $model->findByEmail($email);

        if (!$user || !password_verify($password, $user['password_hash'])) {
            set_flash('error', 'Invalid email or password.');
            redirect('index.php?route=login');
        }

        // Successful login
        session_regenerate_id(true);
        $_SESSION['user'] = [
            'user_id'  => $user['user_id'],
            'username' => $user['username'],
            'email'    => $user['email'],
            'role'     => $user['role'],
        ];
        set_flash('success', 'Login successful. Welcome, ' . $user['username'] . '!');

        $route = match($user['role']) {
            'admin'  => 'admin_dashboard',
            'seller' => 'seller_dashboard',
            default  => 'buyer_dashboard',
        };
        redirect('index.php?route=' . $route);
    }

    public function logout(): void
    {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $p = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000,
                $p['path'], $p['domain'], $p['secure'], $p['httponly']);
        }
        session_destroy();
        session_start();
        set_flash('success', 'You have been logged out successfully.');
        redirect('index.php?route=home');
    }
}