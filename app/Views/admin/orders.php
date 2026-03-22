<?= view('admin/partials/header', ['title' => 'Orders']) ?>
<?= view('admin/partials/sidebar', ['currentPage' => 'orders']) ?>

<div class="page-card">
    <div class="page-title">Order Details</div>

    <table class="admin-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Buyer</th>
                <th>Price</th>
                <th>Seller</th>
                <th>Status</th>
                <th>Date</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>ORD001</td>
                <td>Sample Product</td>
                <td>Sample Buyer</td>
                <td>100.00</td>
                <td>Sample Seller</td>
                <td>Pending</td>
                <td>Sept 18</td>
            </tr>
        </tbody>
    </table>
</div>

<?= view('admin/partials/footer') ?>