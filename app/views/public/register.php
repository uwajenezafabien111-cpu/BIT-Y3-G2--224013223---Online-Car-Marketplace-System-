<?php
require_once __DIR__ . '/../../../core/helpers.php';
$old = $_SESSION['old'] ?? []; 
$errs = $_SESSION['errors'] ?? []; 
unset($_SESSION['old'], $_SESSION['errors']); 
?>
<section class="auth-section">
    <form class="form-card narrow" method="POST" action="index.php?route=register_post" onsubmit="return validateRegister(event)">
        <h1>Create Account</h1>
        
        <!-- The CSRF token function is now safe to use -->
        <?= csrf_field() ?>

        <?php if ($errs): ?>
            <div class="flash flash-error">
                <?php foreach ($errs as $er): ?><div><?= e($er) ?></div><?php endforeach; ?>
            </div>
        <?php endif; ?>

        <div class="form-group">
            <label for="username">Username</label>
            <input type="text" id="username" name="username" required minlength="3" maxlength="50"
                   value="<?= e($old['username'] ?? '') ?>">
        </div>
        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" required
                   value="<?= e($old['email'] ?? '') ?>">
        </div>
        <div class="form-group">
            <label for="password">Password (min 8 chars)</label>
            <input type="password" id="password" name="password" required minlength="8">
        </div>
        <div class="form-group">
            <label for="confirm_password">Confirm Password</label>
            <input type="password" id="confirm_password" name="confirm_password" required minlength="8">
        </div>
        <div class="form-group">
            <label>I want to</label>
            <div class="radio-row">
                <label><input type="radio" name="role" value="buyer" <?= ($old['role'] ?? 'buyer')==='buyer'?'checked':'' ?>> Buy cars</label>
                <label><input type="radio" name="role" value="seller" <?= ($old['role'] ?? '')==='seller'?'checked':'' ?>> Sell cars</label>
            </div>
        </div>
        
        <button class="btn-primary full" type="submit">Register</button>
        <p class="muted">Already have an account? <a href="index.php?route=login">Log in</a></p>
    </form>
</section>