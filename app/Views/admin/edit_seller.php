<?= view('admin/partials/header', ['title' => 'Edit Seller']) ?>
<?= view('admin/partials/sidebar', ['currentPage' => 'seller_accounts']) ?>

<div class="page-title">Update Seller Membership</div>

<div class="card">
    <div class="grid-2" style="margin-bottom:20px;">
        <div>
            <strong>Name:</strong><br>
            <?= esc($seller['full_name'] ?? '-') ?>
        </div>
        <div>
            <strong>Email:</strong><br>
            <?= esc($seller['email'] ?? '-') ?>
        </div>
        <div>
            <strong>Location:</strong><br>
            <?= esc(trim(($seller['city'] ?? '') . ', ' . ($seller['country'] ?? ''))) ?>
        </div>
        <div>
            <strong>Joined:</strong><br>
            <?= !empty($seller['created_at']) ? esc(date('Y-m-d', strtotime($seller['created_at']))) : '-' ?>
        </div>
    </div>

    <form method="post" action="<?= base_url('admin/seller-accounts/update/' . $seller['id']) ?>">
        <?= csrf_field() ?>

        <div class="form-group">
            <label class="form-label">Membership Label</label>
            <input type="text" name="membership_label" class="form-control" value="<?= esc(old('membership_label', $seller['membership_label'] ?? 'Active')) ?>">
        </div>

        <div class="grid-2">
            <div class="form-group">
                <label class="form-label">Subscription Status</label>
                <?php $currentStatus = strtolower(old('subscription_status', $seller['subscription_status'] ?? 'active')); ?>
                <select name="subscription_status" class="form-control">
                    <option value="active" <?= $currentStatus === 'active' ? 'selected' : '' ?>>Active</option>
                    <option value="inactive" <?= $currentStatus === 'inactive' ? 'selected' : '' ?>>Inactive</option>
                    <option value="expired" <?= $currentStatus === 'expired' ? 'selected' : '' ?>>Expired</option>
                </select>
            </div>

            <div class="form-group">
                <label class="form-label">Subscription End Date</label>
                <input type="date" name="subscription_end_date" class="form-control" value="<?= esc(old('subscription_end_date', $seller['subscription_end_date'] ?? '')) ?>">
            </div>
        </div>

        <div style="margin-top:20px;">
            <button type="submit" class="btn btn-green">Save Changes</button>
            <a href="<?= base_url('admin/seller-accounts') ?>" class="btn btn-blue">Go Back</a>
        </div>
    </form>
</div>

<?= view('admin/partials/footer') ?>