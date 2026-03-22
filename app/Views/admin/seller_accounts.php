<?= view('admin/partials/header', ['title' => 'Seller Accounts']) ?>
<?= view('admin/partials/sidebar', ['currentPage' => 'seller_accounts']) ?>

<div class="page-title">Seller Accounts</div>

<div class="card">
    <div class="section-title">Active Membership</div>
    <div class="table-wrap">
        <?php if (!empty($activeSellers)): ?>
            <table>
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Location</th>
                        <th>Membership</th>
                        <th>Until</th>
                        <th>Joined</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($activeSellers as $seller): ?>
                        <tr>
                            <td><?= esc($seller['full_name']) ?></td>
                            <td><?= esc($seller['email']) ?></td>
                            <td><?= esc(trim(($seller['city'] ?? '') . ', ' . ($seller['country'] ?? ''))) ?></td>
                            <td><span class="badge badge-active"><?= esc($seller['membership_label'] ?? 'Active') ?></span></td>
                            <td><?= esc($seller['subscription_end_date'] ?? '-') ?></td>
                            <td><?= !empty($seller['created_at']) ? esc(date('Y-m-d', strtotime($seller['created_at']))) : '-' ?></td>
                            <td><a href="<?= base_url('admin/seller-accounts/edit/' . $seller['id']) ?>" class="btn btn-blue">Edit</a></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p class="muted">No active sellers found.</p>
        <?php endif; ?>
    </div>
</div>

<div class="card">
    <div class="section-title">Expired Membership</div>
    <div class="table-wrap">
        <?php if (!empty($expiredSellers)): ?>
            <table>
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Location</th>
                        <th>Membership</th>
                        <th>Until</th>
                        <th>Joined</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($expiredSellers as $seller): ?>
                        <tr>
                            <td><?= esc($seller['full_name']) ?></td>
                            <td><?= esc($seller['email']) ?></td>
                            <td><?= esc(trim(($seller['city'] ?? '') . ', ' . ($seller['country'] ?? ''))) ?></td>
                            <td><span class="badge badge-expired">Expired</span></td>
                            <td><?= esc($seller['subscription_end_date'] ?? '-') ?></td>
                            <td><?= !empty($seller['created_at']) ? esc(date('Y-m-d', strtotime($seller['created_at']))) : '-' ?></td>
                            <td><a href="<?= base_url('admin/seller-accounts/edit/' . $seller['id']) ?>" class="btn btn-blue">Edit</a></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p class="muted">No expired sellers found.</p>
        <?php endif; ?>
    </div>
</div>

<div class="card">
    <div class="section-title">Inactive Membership</div>
    <div class="table-wrap">
        <?php if (!empty($inactiveSellers)): ?>
            <table>
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Location</th>
                        <th>Membership</th>
                        <th>Until</th>
                        <th>Joined</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($inactiveSellers as $seller): ?>
                        <tr>
                            <td><?= esc($seller['full_name']) ?></td>
                            <td><?= esc($seller['email']) ?></td>
                            <td><?= esc(trim(($seller['city'] ?? '') . ', ' . ($seller['country'] ?? ''))) ?></td>
                            <td><span class="badge badge-inactive"><?= esc($seller['membership_label'] ?? ucfirst($seller['subscription_status'] ?? 'Inactive')) ?></span></td>
                            <td><?= esc($seller['subscription_end_date'] ?? '-') ?></td>
                            <td><?= !empty($seller['created_at']) ? esc(date('Y-m-d', strtotime($seller['created_at']))) : '-' ?></td>
                            <td><a href="<?= base_url('admin/seller-accounts/edit/' . $seller['id']) ?>" class="btn btn-blue">Edit</a></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p class="muted">No inactive sellers found.</p>
        <?php endif; ?>
    </div>
</div>

<?= view('admin/partials/footer') ?>