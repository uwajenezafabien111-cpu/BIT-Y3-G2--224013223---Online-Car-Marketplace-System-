<section class="section">
    <h1>Seller Dashboard</h1>
    <p class="lead">Welcome, <?= e(current_user()['username']) ?>. Manage your listings below.</p>

    <div class="stat-grid">
        <div class="stat"><strong><?= count($cars) ?></strong><span>Total Cars</span></div>
        <div class="stat"><strong><?= count(array_filter($cars, fn($c)=>$c['status']==='available')) ?></strong><span>Available</span></div>
        <div class="stat"><strong><?= count(array_filter($cars, fn($c)=>$c['status']==='sold')) ?></strong><span>Sold</span></div>
    </div>

    <div class="dashboard-actions">
        <a class="btn-primary" href="index.php?route=seller_add_car">+ Add New Car</a>
        <a class="btn-outline" href="index.php?route=seller_my_cars">My Cars</a>
        <a class="btn-outline" href="index.php?route=seller_enquiries">View Enquiries</a>
    </div>
</section>