<?php
require_once __DIR__ . '/../../../core/helpers.php';
?>
<section class="auth-section">
    <form class="form-card narrow" method="POST" action="index.php?route=login_post" onsubmit="return validateLogin(event)">
        <h1>Sign In</h1>
        
        <!-- The CSRF token function is now safe to use -->
        <?= csrf_field() ?>

        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" required autocomplete="email">
        </div>
        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" required autocomplete="current-password">
        </div>
        
        <button class="btn-primary full" type="submit">Log In</button>
        <p class="muted">No account? <a href="index.php?route=register">Create one</a></p>
    </form>
</section>