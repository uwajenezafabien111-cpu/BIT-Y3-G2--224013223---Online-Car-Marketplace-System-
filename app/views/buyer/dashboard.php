<section class="section">
    <h1>Buyer Dashboard</h1>
    <p class="lead">Welcome, <?= e(current_user()['username']) ?>. Browse cars and manage your enquiries.</p>

    <div class="dashboard-actions">
        <a class="btn-primary" href="index.php?route=browse">Browse Cars</a>
        <a class="btn-outline" href="index.php?route=buyer_enquiries">My Enquiries</a>
        <a class="btn-outline" href="index.php?route=profile">Profile</a>
    </div>

    <h2>Recent Enquiries</h2>
    <?php if (empty($enquiries)): ?>
        <p class="muted">You haven't sent any enquiries yet.</p>
    <?php else: ?>
        <ul class="list-clean">
            <?php foreach (array_slice($enquiries, 0, 5) as $e): ?>
                <li><?= e($e['make']) ?> <?= e($e['model']) ?> — <?= e($e['created_at']) ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
</section>