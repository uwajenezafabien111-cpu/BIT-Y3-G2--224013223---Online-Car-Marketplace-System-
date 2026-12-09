<section class="section">
    <div class="row-between">
        <h1>My Cars</h1>
        <a class="btn-primary" href="index.php?route=seller_add_car">+ Add Car</a>
    </div>

    <?php if (empty($cars)): ?>
        <p class="muted">No cars yet. Click "Add Car" to list your first one.</p>
    <?php else: ?>
        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr><th>ID</th><th>Make/Model</th><th>Year</th><th>Price</th><th>Status</th><th>Actions</th></tr>
                </thead>
                <tbody>
                <?php foreach ($cars as $c): ?>
                    <tr>
                        <td><?= (int)$c['car_id'] ?></td>
                        <td><?= e($c['make']) ?> <?= e($c['model']) ?></td>
                        <td><?= (int)$c['year'] ?></td>
                        <td>$<?= number_format((float)$c['price'], 2) ?></td>
                        <td><span class="pill pill-<?= e($c['status']) ?>"><?= e($c['status']) ?></span></td>
                        <td class="actions">
                            <a class="btn-sm" href="index.php?route=seller_edit_car&id=<?= (int)$c['car_id'] ?>">Edit</a>
                            <form method="POST" action="index.php?route=seller_delete_car" onsubmit="return confirm('Delete this car?')" style="display:inline">
                                <?= csrf_field() ?>
                                <input type="hidden" name="car_id" value="<?= (int)$c['car_id'] ?>">
                                <button class="btn-sm danger" type="submit">Delete</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>