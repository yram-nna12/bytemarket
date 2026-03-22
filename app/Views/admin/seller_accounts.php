<?= view('admin/partials/header', ['title' => 'Seller Accounts']) ?>
<?= view('admin/partials/sidebar', ['currentPage' => 'seller_accounts']) ?>

<div class="page-card">
    <div class="page-title">Seller Accounts</div>

    <table class="admin-table">
        <thead>
            <tr>
                <th>Name</th>
                <th>Email</th>
                <th>Location</th>
                <th>Password</th>
                <th>Joined</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>Sample Seller</td>
                <td>example@gmail.com</td>
                <td>Manila, Philippines</td>
                <td>************</td>
                <td>00/00/0000</td>
                <td>
                    <a href="<?= base_url('admin/seller-accounts/edit/1') ?>">Edit</a>
                </td>
            </tr>
        </tbody>
    </table>
</div>

<?= view('admin/partials/footer') ?>