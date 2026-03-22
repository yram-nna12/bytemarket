<div class="admin-sidebar">
    <div class="brand">Byte Market</div>
    <div class="greeting">Hi Admin</div>

    <div class="menu">
        <a href="<?= base_url('admin/dashboard') ?>" class="<?= ($currentPage ?? '') === 'dashboard' ? 'active' : '' ?>">Overview</a>
        <a href="<?= base_url('admin/seller-accounts') ?>" class="<?= ($currentPage ?? '') === 'seller_accounts' ? 'active' : '' ?>">Seller Accounts</a>
        <a href="<?= base_url('admin/buyer-accounts') ?>" class="<?= ($currentPage ?? '') === 'buyer_accounts' ? 'active' : '' ?>">Buyer Accounts</a>
        <a href="<?= base_url('admin/products') ?>" class="<?= ($currentPage ?? '') === 'products' ? 'active' : '' ?>">Products</a>
        <a href="<?= base_url('admin/orders') ?>" class="<?= ($currentPage ?? '') === 'orders' ? 'active' : '' ?>">Orders</a>
    </div>

    <div class="logout-box">
        <a href="<?= base_url('auth/logout') ?>">Log Out</a>
    </div>
</div>

<div class="admin-content">
    <?php if (session()->getFlashdata('success')): ?>
        <div class="flash-success"><?= esc(session()->getFlashdata('success')) ?></div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('error')): ?>
        <div class="flash-error"><?= esc(session()->getFlashdata('error')) ?></div>
    <?php endif; ?>