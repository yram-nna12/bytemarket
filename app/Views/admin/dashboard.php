<?= view('admin/partials/header', ['title' => 'Admin Dashboard']) ?>
<?= view('admin/partials/sidebar', ['currentPage' => 'dashboard']) ?>

<div class="page-title">Admin Dashboard</div>

<div class="card">
    <div class="stats-grid">
        <div class="stat-box blue">
            <small>Total Buyers</small>
            <h2><?= esc($buyerCount ?? 0) ?></h2>
        </div>
        <div class="stat-box green">
            <small>Total Sellers</small>
            <h2><?= esc($sellerCount ?? 0) ?></h2>
        </div>
        <div class="stat-box dark">
            <small>Total Orders</small>
            <h2><?= esc($orderCount ?? 0) ?></h2>
        </div>
    </div>
</div>

<div class="card">
    <div class="section-title">Overall Product Category Count</div>

    <?php if (!empty($categoryCounts)): ?>
        <?php
            $maxCount = max(array_map(static fn($row) => (int) $row['total_products'], $categoryCounts));
            if ($maxCount < 1) $maxCount = 1;
        ?>
        <?php foreach ($categoryCounts as $category): ?>
            <?php
                $count = (int) $category['total_products'];
                $width = ($count / $maxCount) * 100;
            ?>
            <div class="bar-group">
                <div class="bar-label">
                    <span><?= esc($category['category_name'] ?: 'Uncategorized') ?></span>
                    <span><?= esc($count) ?></span>
                </div>
                <div class="bar-bg">
                    <div class="bar-fill" style="width: <?= $width ?>%;"></div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <p class="muted">No category data found yet.</p>
    <?php endif; ?>
</div>

<div class="card">
    <div class="section-title">Seller Membership Status</div>

    <h3 style="margin-bottom:10px;">Active Membership</h3>
    <div class="table-wrap">
        <?php if (!empty($activeSellers)): ?>
            <table>
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Location</th>
                        <th>Status</th>
                        <th>Until</th>
                        <th>Joined</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($activeSellers as $seller): ?>
                        <tr>
                            <td><?= esc($seller['full_name']) ?></td>
                            <td><?= esc($seller['email']) ?></td>
                            <td><?= esc(trim(($seller['city'] ?? '') . ', ' . ($seller['country'] ?? ''))) ?></td>
                            <td><span class="badge badge-active">Active</span></td>
                            <td><?= esc($seller['subscription_end_date'] ?? '-') ?></td>
                            <td><?= !empty($seller['created_at']) ? esc(date('Y-m-d', strtotime($seller['created_at']))) : '-' ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p class="muted">No active sellers found.</p>
        <?php endif; ?>
    </div>

    <br>

    <h3 style="margin-bottom:10px;">Expired Membership</h3>
    <div class="table-wrap">
        <?php if (!empty($expiredSellers)): ?>
            <table>
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Location</th>
                        <th>Status</th>
                        <th>Until</th>
                        <th>Joined</th>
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
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p class="muted">No expired sellers found.</p>
        <?php endif; ?>
    </div>

    <br>

    <h3 style="margin-bottom:10px;">Inactive Membership</h3>
    <div class="table-wrap">
        <?php if (!empty($inactiveSellers)): ?>
            <table>
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Location</th>
                        <th>Status</th>
                        <th>Until</th>
                        <th>Joined</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($inactiveSellers as $seller): ?>
                        <tr>
                            <td><?= esc($seller['full_name']) ?></td>
                            <td><?= esc($seller['email']) ?></td>
                            <td><?= esc(trim(($seller['city'] ?? '') . ', ' . ($seller['country'] ?? ''))) ?></td>
                            <td><span class="badge badge-inactive"><?= esc(ucfirst($seller['subscription_status'] ?? 'inactive')) ?></span></td>
                            <td><?= esc($seller['subscription_end_date'] ?? '-') ?></td>
                            <td><?= !empty($seller['created_at']) ? esc(date('Y-m-d', strtotime($seller['created_at']))) : '-' ?></td>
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