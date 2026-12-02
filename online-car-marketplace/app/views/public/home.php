<section class="hero">
    <div class="hero-content">
        <h1>Find Your Next Car</h1>
        <p>Browse hundreds of quality used cars from trusted sellers.</p>
        <a class="btn-primary btn-lg" href="index.php?route=browse">Browse Now</a>
    </div>
</section>

<section class="section">
    <h2>Featured Cars</h2>
    <div class="car-grid">
        <?php foreach ($cars as $car): ?>
            <article class="car-card">
                <div class="car-image">
                    <img src="assets/images/<?= e(car_image($car['image'] ?? '')) ?>" alt="<?= e($car['make'].' '.$car['model']) ?>">
                </div>
                <div class="car-body">
                    <h3><?= e($car['make']) ?> <?= e($car['model']) ?></h3>
                    <p class="muted"><?= (int)$car['year'] ?> · <?= number_format((int)$car['mileage']) ?> km</p>
                    <p class="price">$<?= number_format((float)$car['price'], 2) ?></p>
                    <a class="btn-outline" href="index.php?route=car_details&id=<?= (int)$car['car_id'] ?>">View Details</a>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
</section>

<section class="section how-it-works">
    <h2>How It Works</h2>
    <div class="steps">
        <div class="step"><span>1</span><h3>Register</h3><p>Create a free buyer or seller account.</p></div>
        <div class="step"><span>2</span><h3>Browse</h3><p>Filter by make, model, year, and price.</p></div>
        <div class="step"><span>3</span><h3>Enquire</h3><p>Contact sellers directly with enquiries.</p></div>
    </div>
</section>