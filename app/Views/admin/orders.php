<?= view('admin/partials/header', ['title' => 'Orders']) ?>
<?= view('admin/partials/sidebar', ['currentPage' => 'orders']) ?>

<div class="page-title">Order Details</div>

<div class="card">
    <div class="table-wrap">
        <?php if (!empty($orders)): ?>
            <table>
                <thead>
                    <tr>
                        <th>Order #</th>
                        <th>Product</th>
                        <th>Buyer</th>
                        <th>Price</th>
                        <th>Seller</th>
                        <th>Status</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($orders as $order): ?>
                        <?php
                            $status = strtolower((string) ($order['item_status'] ?? 'pending'));
                            $badgeClass = 'badge-inactive';
                            if ($status === 'completed' || $status === 'delivered' || $status === 'confirmed') {
                                $badgeClass = 'badge-active';
                            } elseif ($status === 'cancelled' || $status === 'returned') {
                                $badgeClass = 'badge-expired';
                            }
                        ?>
                        <tr>
                            <td><?= esc($order['order_number'] ?? '-') ?></td>
                            <td><?= esc($order['product_title'] ?? '-') ?></td>
                            <td><?= esc($order['buyer_name'] ?? '-') ?></td>
                            <td>₱<?= esc(number_format((float) ($order['unit_price'] ?? 0), 2)) ?></td>
                            <td><?= esc($order['seller_name'] ?? '-') ?></td>
                            <td><span class="badge <?= $badgeClass ?>"><?= esc(ucfirst($status)) ?></span></td>
                            <td><?= !empty($order['created_at']) ? esc(date('Y-m-d', strtotime($order['created_at']))) : '-' ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p class="muted">No orders found.</p>
        <?php endif; ?>
    </div>
</div>

<?= view('admin/partials/footer') ?>