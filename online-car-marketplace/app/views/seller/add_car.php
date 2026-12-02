<?php $errs = $_SESSION['errors'] ?? []; $old = $_SESSION['old'] ?? []; unset($_SESSION['errors'], $_SESSION['old']); ?>
<section class="section">
    <h1>Add New Car</h1>
    <?php if ($errs): ?>
        <div class="flash flash-error"><?php foreach ($errs as $er): ?><div><?= e($er) ?></div><?php endforeach; ?></div>
    <?php endif; ?>

    <form class="form-card" method="POST" action="index.php?route=seller_add_post" onsubmit="return validateCar(event)">
        <?= csrf_field() ?>
        <div class="form-row">
            <div class="form-group"><label>Make</label><input type="text" name="make" required value="<?= e($old['make'] ?? '') ?>"></div>
            <div class="form-group"><label>Model</label><input type="text" name="model" required value="<?= e($old['model'] ?? '') ?>"></div>
        </div>
        <div class="form-row">
            <div class="form-group"><label>Year</label><input type="number" name="year" min="1950" max="<?= (int)date('Y')+1 ?>" required value="<?= e($old['year'] ?? '') ?>"></div>
            <div class="form-group"><label>Price ($)</label><input type="number" name="price" step="0.01" min="1" required value="<?= e($old['price'] ?? '') ?>"></div>
        </div>
        <div class="form-row">
            <div class="form-group"><label>Mileage (km)</label><input type="number" name="mileage" min="0" required value="<?= e($old['mileage'] ?? '') ?>"></div>
            <div class="form-group">
                <label>Status</label>
                <select name="status">
                    <option value="available">Available</option>
                    <option value="pending">Pending</option>
                    <option value="sold">Sold</option>
                </select>
            </div>
        </div>
        <div class="form-group">
            <label>Image filename (optional — from assets/images/)</label>
            <input type="text" name="image" placeholder="e.g., toyota-rav4.jpg" value="<?= e($old['image'] ?? '') ?>">
        </div>
        <button class="btn-primary" type="submit">Save Car</button>
        <a class="btn-outline" href="index.php?route=seller_my_cars">Cancel</a>
    </form>
</section>