<?= view('admin/partials/header', ['title' => 'Edit Seller']) ?>
<?= view('admin/partials/sidebar', ['currentPage' => 'seller_accounts']) ?>

<div class="page-card">
    <div class="page-title">Update Seller Membership</div>

    <form>
        <div class="form-group">
            <label class="form-label">Name</label>
            <input type="text" class="form-control" value="Seller ID: <?= esc($sellerId ?? '') ?>" readonly>
        </div>

        <div class="grid-2">
            <div class="form-group">
                <label class="form-label">Until</label>
                <input type="date" class="form-control">
            </div>

            <div class="form-group">
                <label class="form-label">Status</label>
                <select class="form-control">
                    <option>Active</option>
                    <option>Pending</option>
                    <option>Expired</option>
                </select>
            </div>
        </div>

        <button type="button" class="btn btn-green">Save</button>
        <a href="<?= base_url('admin/seller-accounts') ?>" class="btn btn-blue">Go Back</a>
    </form>
</div>

<?= view('admin/partials/footer') ?>