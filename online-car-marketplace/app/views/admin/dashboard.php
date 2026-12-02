<section class="section">
    <h1>Admin Dashboard</h1>
    <p class="lead">Welcome, <?= e(current_user()['username']) ?>.</p>

    <div class="stat-grid">
        <div class="stat"><strong><?= (int)$stats['users'] ?></strong><span>Users</span></div>
        <div class="stat"><strong><?= (int)$stats['cars'] ?></strong><span>Cars</span></div>
        <div class="stat"><strong><?= (int)$stats['enquiries'] ?></strong><span>Enquiries</span></div>
        <div class="stat"><strong><?= (int)$stats['reports'] ?></strong><span>Reports</span></div>
    </div>

    <h2>Report Status</h2>
    <ul class="list-clean">
        <li>Pending: <strong><?= (int)$stats['pending'] ?></strong></li>
        <li>Reviewed: <strong><?= (int)$stats['reviewed'] ?></strong></li>
        <li>Resolved: <strong><?= (int)$stats['resolved'] ?></strong></li>
    </ul>

    <div class="dashboard-actions">
        <a class="btn-outline" href="index.php?route=admin_users">Users</a>
        <a class="btn-outline" href="index.php?route=admin_cars">Cars</a>
        <a class="btn-outline" href="index.php?route=admin_enquiries">Enquiries</a>
        <a class="btn-outline" href="index.php?route=admin_reports">Reports</a>
    </div>
</section>