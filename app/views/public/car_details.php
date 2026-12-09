<section class="section car-details">
    <div class="car-details-image">
        <img src="assets/images/<?= e(car_image($car['image'] ?? '')) ?>" alt="<?= e($car['make'].' '.$car['model']) ?>">
    </div>
    <div class="car-details-info">
        <h1><?= e($car['make']) ?> <?= e($car['model']) ?></h1>
        <p class="price big">$<?= number_format((float)$car['price'], 2) ?></p>
        <ul class="specs">
            <li><strong>Year:</strong> <?= (int)$car['year'] ?></li>
            <li><strong>Mileage:</strong> <?= number_format((int)$car['mileage']) ?> km</li>
            <li><strong>Status:</strong> <?= e($car['status']) ?></li>
            <li><strong>Seller:</strong> <?= e($car['seller_name']) ?></li>
        </ul>

        <?php if (current_user()): ?>
            <h2>Send Enquiry</h2>
            <form class="form-card" method="POST" action="index.php?route=enquiry_create" onsubmit="return validateEnquiry(event)">
                <?= csrf_field() ?>
                <input type="hidden" name="car_id" value="<?= (int)$car['car_id'] ?>">
                <div class="form-group">
                    <label>Your Name</label>
                    <input type="text" name="buyer_name" required value="<?= e(current_user()['username']) ?>">
                </div>
                <div class="form-group">
                    <label>Phone</label>
                    <input type="text" name="buyer_phone" required>
                </div>
                <div class="form-group">
                    <label>Message</label>
                    <textarea name="message" rows="4" required></textarea>
                </div>
                <button class="btn-primary" type="submit">Send Enquiry</button>
            </form>

            <h2>Report This Car</h2>
            <form class="form-card" method="POST" action="index.php?route=report_create" onsubmit="return validateReport(event)">
                <?= csrf_field() ?>
                <input type="hidden" name="car_id" value="<?= (int)$car['car_id'] ?>">
                <div class="form-group">
                    <label>Reason</label>
                    <textarea name="reason" rows="3" required minlength="5"></textarea>
                </div>
                <button class="btn-danger" type="submit">Report</button>
            </form>
        <?php else: ?>
            <p class="muted">Please <a href="index.php?route=login">log in</a> to enquire or report.</p>
        <?php endif; ?>
    </div>
</section>