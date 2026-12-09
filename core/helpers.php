<?php
/** Global helper functions. */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/** Escape output — XSS prevention. */
function e(?string $value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** Generate (or reuse) a CSRF token for this session. */
function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/** Verify the submitted CSRF token. */
function verify_csrf(?string $token): bool
{
    return !empty($token)
        && !empty($_SESSION['csrf_token'])
        && hash_equals($_SESSION['csrf_token'], $token);
}

/** Hide output that contains CSRF field. */
function csrf_field(): string
{
    return '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">';
}

/** Redirect helper. */
function redirect(string $path): void
{
    header('Location: ' . $path);
    exit;
}

/** Current logged-in user or null. */
function current_user(): ?array
{
    return $_SESSION['user'] ?? null;
}

/** Require any login. */
function require_login(): void
{
    if (!current_user()) {
        redirect('index.php?route=login');
    }
}

/** Require a specific role. */
function require_role(string $role): void
{
    $u = current_user();
    if (!$u || $u['role'] !== $role) {
        http_response_code(403);
        echo '403 Forbidden — you do not have permission to access this page.';
        exit;
    }
}

/** Flash messages. */
function set_flash(string $type, string $message): void
{
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}
function get_flash(): ?array
{
    if (!empty($_SESSION['flash'])) {
        $f = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $f;
    }
    return null;
}

/** Simple input trimming. */
function clean(string $v): string
{
    return trim($v);
}

/** Return an existing car image filename, or the existing fallback image. */
function car_image(string $filename): string
{
    $filename = basename(trim($filename));
    $imagesDir = __DIR__ . '/../public/assets/images';

    if ($filename !== '' && is_file($imagesDir . DIRECTORY_SEPARATOR . $filename)) {
        return $filename;
    }

    return 'nissan-xtrail.jpg';
}