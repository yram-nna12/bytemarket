<div class="admin-sidebar">
    <div class="admin-brand">Byte Market</div>
    <div class="admin-greeting">Hi Admin</div>

    <div class="admin-menu">
        <a href="<?= base_url('admin/dashboard') ?>" class="<?= ($currentPage ?? '') === 'dashboard' ? 'active' : '' ?>">
            Overview
        </a>

        <a href="<?= base_url('admin/seller-accounts') ?>" class="<?= ($currentPage ?? '') === 'seller_accounts' ? 'active' : '' ?>">
            Seller Accounts
        </a>

        <a href="<?= base_url('admin/buyer-accounts') ?>" class="<?= ($currentPage ?? '') === 'buyer_accounts' ? 'active' : '' ?>">
            Buyer Accounts
        </a>

        <a href="<?= base_url('admin/products') ?>" class="<?= ($currentPage ?? '') === 'products' ? 'active' : '' ?>">
            Products
        </a>

        <a href="<?= base_url('admin/orders') ?>" class="<?= ($currentPage ?? '') === 'orders' ? 'active' : '' ?>">
            Orders
        </a>
    </div>

    <div class="logout-link">
        <a href="<?= base_url('auth/logout') ?>">Log Out</a>
    </div>
</div>

<div class="admin-content">