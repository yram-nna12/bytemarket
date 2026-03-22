<?= view('admin/partials/header', ['title' => 'Edit Buyer']) ?>
<?= view('admin/partials/sidebar', ['currentPage' => 'buyer_accounts']) ?>

<div class="page-card">
    <div class="page-title">Update Buyer’s Account</div>

    <form>
        <div class="form-group">
            <label class="form-label">Name</label>
            <input type="text" class="form-control" value="Buyer ID: <?= esc($buyerId ?? '') ?>">
        </div>

        <div class="grid-2">
            <div class="form-group">
                <label class="form-label">Joined Date</label>
                <input type="date" class="form-control">
            </div>

            <div class="form-group">
                <label class="form-label">Role</label>
                <select class="form-control">
                    <option>Buyer</option>
                </select>
            </div>
        </div>

        <div class="form-group">
            <label class="form-label">Email</label>
            <input type="email" class="form-control" value="example@gmail.com">
        </div>

        <div class="form-group">
            <label class="form-label">Password</label>
            <input type="text" class="form-control" value="passwordexample">
        </div>

        <button type="button" class="btn btn-green">Save</button>
        <a href="<?= base_url('admin/buyer-accounts') ?>" class="btn btn-blue">Disregard</a>
    </form>
</div>

<?= view('admin/partials/footer') ?>