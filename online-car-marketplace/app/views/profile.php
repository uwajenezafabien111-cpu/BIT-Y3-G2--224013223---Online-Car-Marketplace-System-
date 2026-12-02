<section class="section">
    <h1>My Profile</h1>
    <form class="form-card narrow" method="POST" action="index.php?route=profile_post">
        <?= csrf_field() ?>
        <div class="form-group">
            <label>Username</label>
            <input type="text" name="username" required value="<?= e($user['username']) ?>">
        </div>
        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" required value="<?= e($user['email']) ?>">
        </div>
        <div class="form-group">
            <label>Role</label>
            <input type="text" value="<?= e($user['role']) ?>" disabled>
        </div>
        <button class="btn-primary" type="submit">Update Profile</button>
    </form>
</section>