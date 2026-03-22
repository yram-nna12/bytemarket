<?= view('admin/partials/header', ['title' => 'Edit Buyer']) ?>
<?= view('admin/partials/sidebar', ['currentPage' => 'buyer_accounts']) ?>

<div class="page-title">Update Buyer Account</div>

<div class="card">
    <div class="grid-2" style="margin-bottom:20px;">
        <div>
            <strong>Current Name:</strong><br>
            <?= esc($buyer['full_name'] ?? '-') ?>
        </div>
        <div>
            <strong>Current Email:</strong><br>
            <?= esc($buyer['email'] ?? '-') ?>
        </div>
    </div>

    <form method="post" action="<?= base_url('admin/buyer-accounts/update/' . $buyer['id']) ?>">
        <?= csrf_field() ?>

        <div class="form-group">
            <label class="form-label">Full Name</label>
            <input type="text" name="full_name" class="form-control" value="<?= esc(old('full_name', $buyer['full_name'] ?? '')) ?>">
        </div>

        <div class="form-group">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control" value="<?= esc(old('email', $buyer['email'] ?? '')) ?>">
        </div>

        <div class="form-group">
            <label class="form-label">New Password</label>
            <input type="text" name="password" class="form-control" value="">
            <small>Leave blank if you do not want to change the password.</small>
        </div>

        <div style="margin-top:20px;">
            <button type="submit" class="btn btn-green">Save Changes</button>
            <a href="<?= base_url('admin/buyer-accounts') ?>" class="btn btn-blue">Go Back</a>
        </div>
    </form>
</div>

<?= view('admin/partials/footer') ?>