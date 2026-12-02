<?php
$u = current_user();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= e($title ?? 'Car Marketplace') ?></title>
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<header class="site-header">
    <div class="container nav-bar">
        <a class="logo" href="index.php?route=home">Car<span>Market</span></a>
        <nav class="nav-links">
            <a href="index.php?route=home">Home</a>
            <a href="index.php?route=browse">Browse Cars</a>
            <a href="index.php?route=about">About</a>
            <a href="index.php?route=contact">Contact</a>
            <?php if ($u): ?>
                <?php if ($u['role'] === 'seller'): ?>
                    <a href="index.php?route=seller_dashboard">Seller Panel</a>
                <?php elseif ($u['role'] === 'buyer'): ?>
                    <a href="index.php?route=buyer_dashboard">Buyer Panel</a>
                <?php elseif ($u['role'] === 'admin'): ?>
                    <a href="index.php?route=admin_dashboard">Admin Panel</a>
                <?php endif; ?>
                <a href="index.php?route=profile"><?= e($u['username']) ?></a>
                <a class="btn-logout" href="index.php?route=logout">Logout</a>
            <?php else: ?>
                <a href="index.php?route=login">Login</a>
                <a class="btn-primary" href="index.php?route=register">Register</a>
            <?php endif; ?>
        </nav>
    </div>
</header>

<?php if ($flash = get_flash()): ?>
    <div class="container">
        <div class="flash flash-<?= e($flash['type']) ?>"><?= e($flash['message']) ?></div>
    </div>
<?php endif; ?>

<main class="container main-content">