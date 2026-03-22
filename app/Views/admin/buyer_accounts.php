<?= view('admin/partials/header', ['title' => 'Buyer Accounts']) ?>
<?= view('admin/partials/sidebar', ['currentPage' => 'buyer_accounts']) ?>

<div class="page-title">Buyer Accounts</div>

<div class="card">
    <div class="table-wrap">
        <?php if (!empty($buyers)): ?>
            <table>
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Location</th>
                        <th>Joined</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($buyers as $buyer): ?>
                        <tr>
                            <td><?= esc($buyer['full_name']) ?></td>
                            <td><?= esc($buyer['email']) ?></td>
                            <td><?= esc(trim(($buyer['city'] ?? '') . ', ' . ($buyer['country'] ?? ''))) ?></td>
                            <td><?= !empty($buyer['created_at']) ? esc(date('Y-m-d', strtotime($buyer['created_at']))) : '-' ?></td>
                            <td><a href="<?= base_url('admin/buyer-accounts/edit/' . $buyer['id']) ?>" class="btn btn-blue">Edit</a></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p class="muted">No buyers found.</p>
        <?php endif; ?>
    </div>
</div>

<?= view('admin/partials/footer') ?>