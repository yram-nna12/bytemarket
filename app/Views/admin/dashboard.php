<?= view('header') ?>

<style>
    .admin-dashboard-wrap {
        padding: 120px 30px 30px;
    }

    .dashboard-title {
        font-size: 32px;
        font-weight: 700;
        margin-bottom: 25px;
    }

    .stats-row {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 18px;
        margin-bottom: 30px;
    }

    .stat-card {
        border-radius: 16px;
        padding: 24px;
        color: #fff;
        font-weight: 700;
        box-shadow: 0 4px 12px rgba(0,0,0,0.08);
    }

    .stat-card small {
        display: block;
        font-size: 15px;
        font-weight: 500;
        margin-bottom: 8px;
        opacity: 0.9;
    }

    .stat-card h2 {
        margin: 0;
        font-size: 34px;
    }

    .stat-buyers {
        background: #2f80ed;
    }

    .stat-sellers {
        background: #27ae60;
    }

    .stat-orders {
        background: #1f1f1f;
    }

    .dashboard-card {
        background: #fff;
        border-radius: 16px;
        padding: 24px;
        margin-bottom: 24px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.08);
    }

    .dashboard-card h3 {
        margin-bottom: 18px;
        font-size: 22px;
    }

    .category-bar-group {
        margin-bottom: 14px;
    }

    .category-label {
        display: flex;
        justify-content: space-between;
        margin-bottom: 6px;
        font-weight: 600;
    }

    .category-bar-bg {
        width: 100%;
        height: 16px;
        background: #eaeaea;
        border-radius: 999px;
        overflow: hidden;
    }

    .category-bar-fill {
        height: 100%;
        background: #2f80ed;
        border-radius: 999px;
    }

    .dashboard-table {
        width: 100%;
        border-collapse: collapse;
    }

    .dashboard-table th,
    .dashboard-table td {
        padding: 12px;
        border-bottom: 1px solid #ddd;
        text-align: left;
        font-size: 14px;
    }

    .dashboard-table th {
        background: #f7f7f7;
    }

    .status-badge {
        display: inline-block;
        padding: 6px 12px;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 700;
    }

    .status-active {
        background: #d4f5dd;
        color: #1e7e34;
    }

    .status-expired {
        background: #ffe0e0;
        color: #b02a37;
    }

    .status-inactive {
        background: #ececec;
        color: #555;
    }

    .empty-text {
        color: #666;
        font-style: italic;
    }

    @media (max-width: 900px) {
        .stats-row {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="admin-dashboard-wrap">
    <h1 class="dashboard-title">Admin Dashboard</h1>

    <div class="stats-row">
        <div class="stat-card stat-buyers">
            <small>Total Buyers</small>
            <h2><?= esc($buyerCount ?? 0) ?></h2>
        </div>

        <div class="stat-card stat-sellers">
            <small>Total Sellers</small>
            <h2><?= esc($sellerCount ?? 0) ?></h2>
        </div>

        <div class="stat-card stat-orders">
            <small>Total Orders</small>
            <h2><?= esc($orderCount ?? 0) ?></h2>
        </div>
    </div>

    <div class="dashboard-card">
        <h3>Overall Product Category Count</h3>

        <?php if (!empty($categoryCounts)): ?>
            <?php
                $maxCount = max(array_column($categoryCounts, 'total_products'));
                if ($maxCount < 1) $maxCount = 1;
            ?>

            <?php foreach ($categoryCounts as $category): ?>
                <?php
                    $count = (int) $category['total_products'];
                    $width = ($count / $maxCount) * 100;
                ?>
                <div class="category-bar-group">
                    <div class="category-label">
                        <span><?= esc($category['category_name'] ?? 'Uncategorized') ?></span>
                        <span><?= esc($count) ?></span>
                    </div>
                    <div class="category-bar-bg">
                        <div class="category-bar-fill" style="width: <?= $width ?>%;"></div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p class="empty-text">No category data found yet.</p>
        <?php endif; ?>
    </div>

    <div class="dashboard-card">
        <h3>Seller Membership Status</h3>

        <h4 style="margin-bottom: 10px;">Active Membership</h4>
        <?php if (!empty($activeSellers)): ?>
            <table class="dashboard-table">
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
                            <td><span class="status-badge status-active">Active</span></td>
                            <td><?= esc($seller['subscription_end_date'] ?? '-') ?></td>
                            <td><?= esc(date('Y-m-d', strtotime($seller['created_at']))) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p class="empty-text">No active sellers found.</p>
        <?php endif; ?>

        <br>

        <h4 style="margin-bottom: 10px;">Expired Membership</h4>
        <?php if (!empty($expiredSellers)): ?>
            <table class="dashboard-table">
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
                            <td><span class="status-badge status-expired">Expired</span></td>
                            <td><?= esc($seller['subscription_end_date'] ?? '-') ?></td>
                            <td><?= esc(date('Y-m-d', strtotime($seller['created_at']))) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p class="empty-text">No expired sellers found.</p>
        <?php endif; ?>

        <br>

        <h4 style="margin-bottom: 10px;">Inactive Membership</h4>
        <?php if (!empty($inactiveSellers)): ?>
            <table class="dashboard-table">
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
                            <td><span class="status-badge status-inactive"><?= esc(ucfirst($seller['subscription_status'] ?? 'inactive')) ?></span></td>
                            <td><?= esc($seller['subscription_end_date'] ?? '-') ?></td>
                            <td><?= esc(date('Y-m-d', strtotime($seller['created_at']))) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p class="empty-text">No inactive sellers found.</p>
        <?php endif; ?>
    </div>
</div>

<?= view('footer') ?>