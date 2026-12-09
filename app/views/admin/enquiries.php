<section class="section">
    <h1>Manage Enquiries</h1>
    <div class="table-wrap">
        <table class="data-table">
            <thead><tr><th>ID</th><th>Car</th><th>Buyer</th><th>Phone</th><th>Message</th><th>Date</th><th>Actions</th></tr></thead>
            <tbody>
            <?php foreach ($enquiries as $e): ?>
                <tr>
                    <td><?= (int)$e['enquiry_id'] ?></td>
                    <td><?= e($e['make']) ?> <?= e($e['model']) ?></td>
                    <td><?= e($e['buyer_name']) ?></td>
                    <td><?= e($e['buyer_phone']) ?></td>
                    <td><?= e($e['message']) ?></td>
                    <td><?= e($e['created_at']) ?></td>
                    <td>
                        <form method="POST" action="index.php?route=admin_enq_delete" onsubmit="return confirm('Delete enquiry?')" class="inline-form">
                            <?= csrf_field() ?>
                            <input type="hidden" name="enquiry_id" value="<?= (int)$e['enquiry_id'] ?>">
                            <button class="btn-sm danger" type="submit">Delete</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>