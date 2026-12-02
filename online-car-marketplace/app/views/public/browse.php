<section class="section">
    <h1>Browse Cars</h1>

    <form id="search-form" class="search-bar" onsubmit="event.preventDefault(); runLiveSearch();">
        <input type="text" id="f-make"  placeholder="Make (e.g., Toyota)">
        <input type="text" id="f-model" placeholder="Model">
        <input type="number" id="f-year" placeholder="Year" min="1950" max="2100">
        <input type="number" id="f-min" placeholder="Min $" min="0">
        <input type="number" id="f-max" placeholder="Max $" min="0">
        <button class="btn-primary" type="submit">Search</button>
    </form>

    <div id="search-status" class="muted small"></div>

    <div id="car-results" class="car-grid">
        <!-- SAFETY CHECK: If $cars is missing or empty, handle it gracefully -->
        <?php if (isset($cars) && is_array($cars) && count($cars) > 0): ?>
            
            <?php foreach ($cars as $car): ?>
                <article class="car-card">
                    <div class="car-image">
                        <img src="assets/images/<?= e(car_image($car['image'] ?? '')) ?>" alt="<?= e($car['make'].' '.$car['model']) ?>">
                    </div>
                    <div class="car-body">
                        <h3><?= e($car['make']) ?> <?= e($car['model']) ?></h3>
                        <p class="muted"><?= (int)$car['year'] ?> · <?= number_format((int)$car['mileage']) ?> km · <?= e($car['status']) ?></p>
                        <p class="price">$<?= number_format((float)$car['price'], 2) ?></p>
                        <a class="btn-outline" href="index.php?route=car_details&id=<?= (int)$car['car_id'] ?>">View Details</a>
                    </div>
                </article>
            <?php endforeach; ?>

        <?php else: ?>
            <!-- Fallback message if no cars are found -->
            <p class="muted">No cars available at the moment.</p>
        <?php endif; ?>
    </div>
</section>