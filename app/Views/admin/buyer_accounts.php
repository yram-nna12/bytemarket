<?= view('admin/partials/header', ['title' => 'Buyer Accounts']) ?>
<?= view('admin/partials/sidebar', ['currentPage' => 'buyer_accounts']) ?>

<div class="page-card">
    <div class="page-title">Buyers Account</div>

    <table class="admin-table">
        <thead>
            <tr>
                <th>Name</th>
                <th>Email</th>
                <th>Password</th>
                <th>Joined</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>Placeholder Buyer</td>
                <td>example@gmail.com</td>
                <td>************</td>
                <td>00/00/0000</td>
                <td><a href="<?= base_url('admin/buyer-accounts/edit/1') ?>">Edit</a></td>
            </tr>
        </tbody>
    </table>
</div>

<?= view('admin/partials/footer') ?>