<section class="section">
    <h1>Manage Cars</h1>
    <div class="table-wrap">
        <table class="data-table">
            <thead><tr><th>ID</th><th>Make/Model</th><th>Year</th><th>Price</th><th>Seller</th><th>Status</th><th>Actions</th></tr></thead>
            <tbody>
            <?php foreach ($cars as $c): ?>
                <tr>
                    <td><?= (int)$c['car_id'] ?></td>
                    <td><?= e($c['make']) ?> <?= e($c['model']) ?></td>
                    <td><?= (int)$c['year'] ?></td>
                    <td>$<?= number_format((float)$c['price'], 2) ?></td>
                    <td><?= e($c['seller_name']) ?></td>
                    <td>
                        <form method="POST" action="index.php?route=admin_car_update" class="inline-form">
                            <?= csrf_field() ?>
                            <input type="hidden" name="car_id" value="<?= (int)$c['car_id'] ?>">
                            <select name="status" onchange="this.form.submit()">
                                <?php foreach (['available','pending','sold'] as $s): ?>
                                    <option value="<?= $s ?>" <?= $c['status']===$s?'selected':'' ?>><?= $s ?></option>
                                <?php endforeach; ?>
                            </select>
                        </form>
                    </td>
                    <td>
                        <a class="btn-sm" href="index.php?route=car_details&id=<?= (int)$c['car_id'] ?>">View</a>
                        <form method="POST" action="index.php?route=admin_car_delete" onsubmit="return confirm('Delete car?')" class="inline-form">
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
</section>