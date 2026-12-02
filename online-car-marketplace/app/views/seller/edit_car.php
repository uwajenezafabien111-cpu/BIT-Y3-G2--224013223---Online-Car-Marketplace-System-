<?php $errs = $_SESSION['errors'] ?? []; unset($_SESSION['errors']); ?>
<section class="section">
    <h1>Edit Car #<?= (int)$car['car_id'] ?></h1>
    <?php if ($errs): ?><div class="flash flash-error"><?php foreach ($errs as $er): ?><div><?= e($er) ?></div><?php endforeach; ?></div><?php endif; ?>

    <form class="form-card" method="POST" action="index.php?route=seller_edit_post" onsubmit="return validateCar(event)">
        <?= csrf_field() ?>
        <input type="hidden" name="car_id" value="<?= (int)$car['car_id'] ?>">
        <div class="form-row">
            <div class="form-group"><label>Make</label><input type="text" name="make" required value="<?= e($car['make']) ?>"></div>
            <div class="form-group"><label>Model</label><input type="text" name="model" required value="<?= e($car['model']) ?>"></div>
        </div>
        <div class="form-row">
            <div class="form-group"><label>Year</label><input type="number" name="year" min="1950" required value="<?= (int)$car['year'] ?>"></div>
            <div class="form-group"><label>Price ($)</label><input type="number" name="price" step="0.01" min="1" required value="<?= e($car['price']) ?>"></div>
        </div>
        <div class="form-row">
            <div class="form-group"><label>Mileage (km)</label><input type="number" name="mileage" min="0" required value="<?= (int)$car['mileage'] ?>"></div>
            <div class="form-group">
                <label>Status</label>
                <select name="status">
                    <?php foreach (['available','pending','sold'] as $s): ?>
                        <option value="<?= $s ?>" <?= $car['status']===$s?'selected':'' ?>><?= ucfirst($s) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>
        <div class="form-group">
            <label>Image filename</label>
            <input type="text" name="image" value="<?= e($car['image']) ?>">
        </div>
        <button class="btn-primary" type="submit">Update Car</button>
        <a class="btn-outline" href="index.php?route=seller_my_cars">Cancel</a>
    </form>
</section>