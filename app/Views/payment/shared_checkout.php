<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($pageTitle ?? 'Payment Details') ?></title>
    <?= $this->include('payment/partials/checkout_styles') ?>
</head>
<body>
<div class="page">
    <div class="shell">
        <div class="panel">
            <div class="topbar">
                <div class="brand">ByteMarket</div>
                <input class="search" type="text" value="" placeholder="Search" readonly>
                <div class="top-actions">
                    <span>🛒</span>
                    <span>🏠</span>
                    <div class="avatar"></div>
                </div>
            </div>

            <div class="content">
                <div class="decor-1"></div>
                <div class="decor-2"></div>
                <div class="decor-3"></div>

                <?= $this->include('payment/partials/checkout_method_section') ?>
                <?= $this->include('payment/partials/checkout_details_section') ?>
            </div>

            <div class="footer">
                <div>REACH US • Facebook • Instagram • Twitter</div>
                <div class="brand" style="font-size:14px;">ByteMarket</div>
                <div class="footer-links">
                    <span>CONTACT US</span>
                    <span>TERMS</span>
                    <span>PRIVACY</span>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->include('payment/partials/checkout_modals') ?>
<?= $this->include('payment/partials/checkout_scripts') ?>
</body>
</html>