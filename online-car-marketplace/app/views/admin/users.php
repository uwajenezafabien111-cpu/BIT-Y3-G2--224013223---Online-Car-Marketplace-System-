<section class="section">
    <h1>Manage Users</h1>
    <div class="table-wrap">
        <table class="data-table">
            <thead><tr><th>ID</th><th>Username</th><th>Email</th><th>Role</th><th>Created</th><th>Actions</th></tr></thead>
            <tbody>
            <?php foreach ($users as $u): ?>
                <tr>
                    <td><?= (int)$u['user_id'] ?></td>
                    <td><?= e($u['username']) ?></td>
                    <td><?= e($u['email']) ?></td>
                    <td>
                        <form method="POST" action="index.php?route=admin_user_update" class="inline-form">
                            <?= csrf_field() ?>
                            <input type="hidden" name="user_id" value="<?= (int)$u['user_id'] ?>">
                            <input type="hidden" name="username" value="<?= e($u['username']) ?>">
                            <input type="hidden" name="email" value="<?= e($u['email']) ?>">
                            <select name="role" onchange="this.form.submit()">
                                <?php foreach (['admin','seller','buyer'] as $r): ?>
                                    <option value="<?= $r ?>" <?= $u['role']===$r?'selected':'' ?>><?= $r ?></option>
                                <?php endforeach; ?>
                            </select>
                        </form>
                    </td>
                    <td><?= e($u['created_at']) ?></td>
                    <td>
                        <form method="POST" action="index.php?route=admin_user_delete" onsubmit="return confirm('Delete user?')" class="inline-form">
                            <?= csrf_field() ?>
                            <input type="hidden" name="user_id" value="<?= (int)$u['user_id'] ?>">
                            <button class="btn-sm danger" type="submit">Delete</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>