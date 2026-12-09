<?php
require_once __DIR__ . '/../../core/Controller.php';
require_once __DIR__ . '/../../core/helpers.php';
require_once __DIR__ . '/../models/User.php';

class UserController extends Controller
{
    public function profile(): void
    {
        require_login();
        $u = (new User())->findById(current_user()['user_id']);
        $this->view('profile', ['user' => $u], 'My Profile');
    }

    public function updateProfile(): void
    {
        require_login();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect('index.php?route=profile');
        if (!verify_csrf($_POST['csrf_token'] ?? null)) { set_flash('error','Invalid CSRF.'); redirect('index.php?route=profile'); }

        $username = clean($_POST['username'] ?? '');
        $email    = clean($_POST['email'] ?? '');
        $errors = [];
        if (!preg_match('/^[A-Za-z0-9_]{3,50}$/', $username)) $errors[] = 'Invalid username.';
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Invalid email.';

        if ($errors) { set_flash('error', implode(' ', $errors)); redirect('index.php?route=profile'); }

        $model = new User();
        $model->update(current_user()['user_id'], $username, $email);
        $_SESSION['user']['username'] = $username;
        $_SESSION['user']['email']    = $email;
        set_flash('success', 'Profile updated.');
        redirect('index.php?route=profile');
    }
}