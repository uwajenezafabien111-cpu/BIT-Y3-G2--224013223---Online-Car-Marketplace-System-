<section class="section">
    <h1>My Enquiries</h1>
    <?php if (empty($enquiries)): ?>
        <p class="muted">No enquiries yet.</p>
    <?php else: ?>
        <div class="table-wrap">
            <table class="data-table">
                <thead><tr><th>Car</th><th>Message</th><th>Sent</th></tr></thead>
                <tbody>
                <?php foreach ($enquiries as $e): ?>
                    <tr>
                        <td><?= e($e['make']) ?> <?= e($e['model']) ?> (<?= (int)$e['year'] ?>)</td>
                        <td><?= e($e['message']) ?></td>
                        <td><?= e($e['created_at']) ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>