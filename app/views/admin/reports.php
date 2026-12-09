<section class="section">
    <h1>Manage Reports</h1>
    <div class="table-wrap">
        <table class="data-table">
            <thead><tr><th>ID</th><th>Car</th><th>Reporter</th><th>Reason</th><th>Status</th><th>Date</th><th>Actions</th></tr></thead>
            <tbody>
            <?php foreach ($reports as $r): ?>
                <tr>
                    <td><?= (int)$r['report_id'] ?></td>
                    <td><?= e($r['make']) ?> <?= e($r['model']) ?></td>
                    <td><?= e($r['reporter']) ?></td>
                    <td><?= e($r['reason']) ?></td>
                    <td>
                        <form method="POST" action="index.php?route=admin_rep_update" class="inline-form">
                            <?= csrf_field() ?>
                            <input type="hidden" name="report_id" value="<?= (int)$r['report_id'] ?>">
                            <select name="status" onchange="this.form.submit()">
                                <?php foreach (['pending','reviewed','resolved'] as $s): ?>
                                    <option value="<?= $s ?>" <?= $r['status']===$s?'selected':'' ?>><?= $s ?></option>
                                <?php endforeach; ?>
                            </select>
                        </form>
                    </td>
                    <td><?= e($r['created_at']) ?></td>
                    <td>
                        <form method="POST" action="index.php?route=admin_rep_delete" onsubmit="return confirm('Delete report?')" class="inline-form">
                            <?= csrf_field() ?>
                            <input type="hidden" name="report_id" value="<?= (int)$r['report_id'] ?>">
                            <button class="btn-sm danger" type="submit">Delete</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>