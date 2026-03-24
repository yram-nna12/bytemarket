<?php
$isBuyer = ($userRole ?? 'buyer') === 'buyer';
$isSeller = ($userRole ?? '') === 'seller';
$isMembershipActive = ($membershipStatus ?? 'none') === 'active';

$paymentMethods = is_array($paymentMethods ?? null) ? $paymentMethods : [];
$cashOutMethods = is_array($cashOutMethods ?? null) ? $cashOutMethods : [];
$emailAddress = trim((string) ($emailAddress ?? ''));

$flashSuccess = session()->getFlashdata('success');
$flashError = session()->getFlashdata('error');
$flashInfo = session()->getFlashdata('info');
$flashErrors = session()->getFlashdata('errors');
if (!is_array($flashErrors)) {
    $flashErrors = [];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Account Settings</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap');

        * {
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            margin: 0;
            padding-top: 110px;
            background: #f5f6f8;
            color: #1f2937;
        }

        .settings-page-wrap {
            max-width: 1120px;
            margin: 28px auto 40px;
            padding: 0;
        }

        .settings-shell {
            background: #fff;
            border: 1px solid #e6e7eb;
            position: relative;
            overflow: hidden;
        }

        .settings-shell::before,
        .settings-shell::after {
            content: "";
            position: absolute;
            pointer-events: none;
            opacity: .12;
        }

        .settings-shell::before {
            width: 160px;
            height: 160px;
            border-radius: 50%;
            background: #a9c4ef;
            right: 80px;
            bottom: 120px;
        }

        .settings-shell::after {
            width: 120px;
            height: 10px;
            background: #9fd8ae;
            right: 50px;
            top: 250px;
            transform: rotate(-30deg);
            border-radius: 8px;
        }

        .settings-content {
            position: relative;
            z-index: 1;
            padding: 26px 34px 36px;
        }

        .section {
            padding: 18px 0 24px;
            border-top: 1px solid #e5e7eb;
        }

        .section:first-of-type {
            border-top: 0;
            padding-top: 0;
        }

        .section-title {
            font-size: 18px;
            font-weight: 700;
            margin-bottom: 4px;
            color: #111827;
        }

        .section-helper {
            font-size: 11px;
            color: #6b7280;
            line-height: 1.45;
            margin-bottom: 14px;
            max-width: 420px;
        }

        .flash-stack {
            display: grid;
            gap: 12px;
            margin-bottom: 16px;
        }

        .flash {
            border-radius: 10px;
            padding: 14px 16px;
            font-size: 13px;
            line-height: 1.5;
            border: 1px solid transparent;
        }

        .flash-success {
            background: #edf9f0;
            border-color: #b7e4c0;
            color: #166534;
        }

        .flash-error {
            background: #fff1f1;
            border-color: #f2b8b5;
            color: #b42318;
        }

        .flash-info {
            background: #eff6ff;
            border-color: #bfdbfe;
            color: #1d4ed8;
        }

        .flash-title {
            font-weight: 700;
            margin-bottom: 4px;
        }

        .flash ul {
            margin: 8px 0 0;
            padding-left: 18px;
        }

        .row-2 {
            display: grid;
            grid-template-columns: 230px 230px;
            gap: 26px;
            align-items: center;
            margin-bottom: 12px;
        }

        .password-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 10px;
            max-width: 230px;
            margin-bottom: 12px;
        }

        .input {
            width: 100%;
            height: 40px;
            border: 0;
            background: #d9d9d9;
            border-radius: 4px;
            padding: 0 14px;
            font-size: 12px;
            color: #444;
        }

        .input::placeholder {
            color: #8a8a8a;
        }

        .btn {
            border: 0;
            border-radius: 4px;
            padding: 9px 14px;
            font-size: 11px;
            font-weight: 700;
            cursor: pointer;
            transition: .18s ease;
            line-height: 1;
            text-decoration: none;
            display: inline-block;
        }

        .btn:hover {
            transform: translateY(-1px);
        }

        .btn-blue {
            background: #2f80ed;
            color: #fff;
        }

        .btn-red {
            background: #e53935;
            color: #fff;
        }

        .btn-green {
            background: #28a745;
            color: #fff;
        }

        .btn-muted {
            background: #e5e7eb;
            color: #374151;
        }

        .method-grid {
            display: flex;
            gap: 24px;
            flex-wrap: wrap;
            align-items: center;
        }

        .method-card {
            width: 190px;
            min-height: 42px;
            border: 1px solid #dddddd;
            border-radius: 10px;
            background: #fff;
            box-shadow: 0 3px 8px rgba(0,0,0,.04);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 10px 14px;
            cursor: pointer;
            transition: .18s ease;
        }

        .method-card:hover {
            transform: translateY(-1px);
            border-color: #cfd7e2;
        }

        .method-card.is-selected {
            border-color: #7bc67e;
            box-shadow: 0 0 0 3px rgba(40, 167, 69, .10), 0 6px 14px rgba(0,0,0,.04);
        }

        .method-left {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .method-logo {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            display: grid;
            place-items: center;
            font-weight: 800;
            font-size: 14px;
            border: 1px solid #e5e7eb;
            background: #fff;
        }

        .logo-gcash { color: #0057d9; }
        .logo-maya { color: #22c55e; }

        .method-text {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .method-name {
            font-size: 14px;
            font-weight: 500;
            color: #111827;
        }

        .method-badge {
            font-size: 8px;
            color: #b1b1b1;
            text-transform: uppercase;
            font-weight: 700;
        }

        .method-card input[type="radio"] {
            accent-color: #28a745;
            transform: scale(1.04);
        }

        .method-actions {
            display: flex;
            gap: 10px;
            align-items: center;
            margin-top: 12px;
        }

        .icon-submit-btn {
            width: 28px;
            height: 28px;
            border-radius: 50%;
            border: 2px solid #2f80ed;
            background: transparent;
            color: #2f80ed;
            display: inline-grid;
            place-items: center;
            font-size: 20px;
            line-height: 1;
            cursor: pointer;
            padding: 0;
            transition: .18s ease;
            text-decoration: none;
            flex: 0 0 28px;
        }

        .icon-submit-btn:hover {
            transform: translateY(-1px);
            background: rgba(47, 128, 237, .05);
        }

        .membership-line {
            display: flex;
            align-items: baseline;
            gap: 8px;
            flex-wrap: wrap;
        }

        .membership-active {
            color: #28a745;
            font-weight: 700;
            font-size: 18px;
        }

        .membership-date {
            color: #6b7280;
            font-size: 11px;
        }

        .membership-card {
            width: 180px;
            border-radius: 10px;
            background: linear-gradient(180deg, #0d1b4c 0%, #08122f 100%);
            color: #fff;
            padding: 14px;
            box-shadow: 0 10px 24px rgba(0,0,0,.12);
            margin-top: 14px;
        }

        .membership-card-brand {
            font-size: 8px;
            opacity: .88;
            margin-bottom: 12px;
            font-weight: 700;
        }

        .membership-card-title {
            font-size: 11px;
            font-weight: 700;
            margin-bottom: 10px;
        }

        .membership-price {
            font-size: 34px;
            font-weight: 800;
            line-height: 1;
            margin-bottom: 8px;
        }

        .membership-period {
            font-size: 10px;
            opacity: .85;
            margin-left: 4px;
        }

        .membership-start {
            font-size: 9px;
            opacity: .88;
            margin-bottom: 10px;
        }

        .membership-features {
            margin: 0;
            padding-left: 14px;
            font-size: 9px;
            line-height: 1.5;
        }

        .membership-actions {
            margin-top: 12px;
        }

        .overlay {
            position: fixed;
            inset: 0;
            background: rgba(17, 24, 39, .38);
            display: none;
            align-items: center;
            justify-content: center;
            padding: 20px;
            z-index: 1000;
        }

        .overlay.show {
            display: flex !important;
        }

        .modal-box {
            width: 100%;
            max-width: 420px;
            background: #fff;
            border-radius: 14px;
            box-shadow: 0 20px 50px rgba(0,0,0,.18);
            padding: 24px;
            text-align: center;
        }

        .modal-box h3 {
            margin: 0 0 10px;
            font-size: 20px;
            font-weight: 700;
            color: #111827;
        }

        .modal-box p {
            margin: 0 0 18px;
            font-size: 13px;
            line-height: 1.6;
            color: #4b5563;
        }

        .modal-actions {
            display: flex;
            gap: 10px;
            justify-content: center;
            align-items: center;
            flex-wrap: wrap;
        }

        .chooser-modal {
            width: 100%;
            max-width: 360px;
            background: #fff;
            border-radius: 18px;
            box-shadow: 0 20px 50px rgba(0,0,0,.18);
            padding: 24px 20px 18px;
        }

        .chooser-title {
            text-align: center;
            font-size: 16px;
            font-weight: 800;
            line-height: 1.35;
            margin: 0 0 18px;
            color: #111827;
        }

        .chooser-list {
            display: grid;
            gap: 10px;
        }

        .chooser-option {
            width: 100%;
            border: 1px solid #d9dce3;
            background: #fff;
            border-radius: 999px;
            min-height: 40px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 14px;
            cursor: pointer;
            transition: .18s ease;
        }

        .chooser-option:hover {
            border-color: #2f80ed;
            transform: translateY(-1px);
        }

        .chooser-option.is-selected {
            background: #2f80ed;
            color: #fff;
            border-color: #2f80ed;
        }

        .chooser-option.is-disabled {
            opacity: .55;
            cursor: not-allowed;
        }

        .chooser-option.is-disabled:hover {
            transform: none;
            border-color: #d9dce3;
        }

        .chooser-option-left {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .chooser-badge {
            font-size: 10px;
            font-weight: 700;
            text-transform: uppercase;
            color: #6b7280;
        }

        .chooser-option.is-selected .chooser-badge {
            color: rgba(255,255,255,.85);
        }

        .chooser-actions {
            display: flex;
            justify-content: center;
            gap: 10px;
            margin-top: 16px;
            flex-wrap: wrap;
        }

        .chooser-form-box {
            width: 100%;
            max-width: 520px;
            background: #fff;
            border-radius: 18px;
            box-shadow: 0 20px 50px rgba(0,0,0,.18);
            padding: 24px 28px;
        }

        .chooser-form-header {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 14px;
            margin-bottom: 18px;
        }

        .chooser-form-title {
            font-size: 18px;
            font-weight: 800;
            color: #111827;
            margin: 0 0 4px;
        }

        .chooser-form-subtitle {
            font-size: 12px;
            color: #6b7280;
            margin: 0;
        }

        .security-badges {
            text-align: right;
            font-size: 11px;
            color: #2563eb;
            font-weight: 700;
            line-height: 1.3;
        }

        .chooser-form-grid {
            display: grid;
            gap: 14px;
        }

        .chooser-field label {
            display: block;
            font-size: 11px;
            font-weight: 600;
            color: #374151;
            margin-bottom: 6px;
        }

        .chooser-field input {
            width: 100%;
            height: 40px;
            border: 0;
            background: #e5e5e5;
            border-radius: 4px;
            padding: 0 12px;
            font-size: 12px;
            color: #444;
        }

        .chooser-note {
            margin-top: 10px;
            font-size: 12px;
            color: #6b7280;
            line-height: 1.5;
        }

        @media (max-width: 768px) {
            body {
                padding-top: 90px;
            }

            .settings-page-wrap {
                margin: 0;
            }

            .settings-shell {
                border-left: 0;
                border-right: 0;
            }

            .settings-content {
                padding: 20px 16px 28px;
            }

            .row-2 {
                grid-template-columns: 1fr;
                gap: 10px;
                max-width: 230px;
            }

            .chooser-form-box {
                padding: 20px 18px;
            }
        }
    </style>
</head>
<body>

<?= $this->include('header') ?>

<div class="settings-page-wrap">
    <div class="settings-shell">
        <div class="settings-content">
            <?php if ($flashSuccess || $flashError || $flashInfo || !empty($flashErrors)): ?>
                <div class="flash-stack">
                    <?php if (!empty($flashSuccess)): ?>
                        <div class="flash flash-success">
                            <div class="flash-title">Success</div>
                            <div><?= esc((string) $flashSuccess) ?></div>
                        </div>
                    <?php endif; ?>

                    <?php if (!empty($flashError)): ?>
                        <div class="flash flash-error">
                            <div class="flash-title">Error</div>
                            <div><?= esc((string) $flashError) ?></div>
                        </div>
                    <?php endif; ?>

                    <?php if (!empty($flashInfo)): ?>
                        <div class="flash flash-info">
                            <div class="flash-title">Information</div>
                            <div><?= esc((string) $flashInfo) ?></div>
                        </div>
                    <?php endif; ?>

                    <?php if (!empty($flashErrors)): ?>
                        <div class="flash flash-error">
                            <div class="flash-title">Please check the following:</div>
                            <ul>
                                <?php foreach ($flashErrors as $message): ?>
                                    <li><?= esc((string) $message) ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endif; ?>

            <div class="section">
                <div class="section-title">Email Address</div>
                <div class="section-helper">
                    *Enter new email for updating the current email address
                </div>

                <form action="<?= base_url('subscription/update_email') ?>" method="post">
                    <?= csrf_field() ?>
                    <div class="row-2">
                        <input class="input" type="text" value="<?= esc($emailAddress !== '' ? $emailAddress : 'example@gmail.com') ?>" readonly>
                        <input class="input" type="email" name="new_email" placeholder="Enter New Email for Update" required>
                    </div>
                    <button type="submit" class="btn btn-blue">Save Email Address</button>
                </form>
            </div>

            <div class="section">
                <div class="section-title">Password</div>
                <div class="section-helper">
                    *Enter new password for updating the current password<br>
                    *For security, choose a strong password.
                </div>

                <form action="<?= base_url('subscription/update_password') ?>" method="post">
                    <?= csrf_field() ?>
                    <div class="password-grid">
                        <input class="input" type="password" name="current_password" placeholder="Current Password" required>
                        <input class="input" type="password" name="new_password" placeholder="Enter New Password" required>
                        <input class="input" type="password" name="confirm_password" placeholder="Confirm Password" required>
                    </div>
                    <button type="submit" class="btn btn-blue">Save Password</button>
                </form>
            </div>

            <div class="section">
                <div class="section-title">Payment Method</div>

                <form action="<?= base_url('subscription/update_payment_method') ?>" method="post" id="paymentMethodForm">
                    <?= csrf_field() ?>

                    <div class="method-grid">
                        <?php foreach ($paymentMethods as $method): ?>
                            <?php
                                $code = strtolower(trim((string) ($method['code'] ?? '')));
                                $label = (string) ($method['label'] ?? ucfirst($code));
                                $isDefault = (bool) ($method['is_default'] ?? false);
                            ?>
                            <label class="method-card <?= $isDefault ? 'is-selected' : '' ?>">
                                <div class="method-left">
                                    <div class="method-logo <?= $code === 'maya' ? 'logo-maya' : 'logo-gcash' ?>">
                                        <?= $code === 'maya' ? 'M' : 'G' ?>
                                    </div>
                                    <div class="method-text">
                                        <span class="method-name"><?= esc($label) ?></span>
                                        <?php if ($isDefault): ?>
                                            <span class="method-badge">Default</span>
                                        <?php endif; ?>
                                    </div>
                                </div>

                                <input type="radio" name="payment_method" value="<?= esc($code) ?>" <?= $isDefault ? 'checked' : '' ?>>
                            </label>
                        <?php endforeach; ?>
                    </div>

                    <div class="method-actions">
                        <button type="submit" class="btn btn-blue">Save Payment Method</button>
                        <button type="button" class="icon-submit-btn" id="openPaymentMethodChooser" title="Add Payment Method">+</button>
                    </div>
                </form>
            </div>

            <?php if ($isSeller): ?>
                <div class="section">
                    <div class="section-title">Cash Out Method</div>

                    <form action="<?= base_url('subscription/update_cashout') ?>" method="post" id="cashoutMethodForm">
                        <?= csrf_field() ?>

                        <div class="method-grid">
                            <?php foreach ($cashOutMethods as $method): ?>
                                <?php
                                    $code = strtolower(trim((string) ($method['code'] ?? '')));
                                    $label = (string) ($method['label'] ?? ucfirst($code));
                                    $isDefault = (bool) ($method['is_default'] ?? false);
                                ?>
                                <label class="method-card <?= $isDefault ? 'is-selected' : '' ?>">
                                    <div class="method-left">
                                        <div class="method-logo <?= $code === 'maya' ? 'logo-maya' : 'logo-gcash' ?>">
                                            <?= $code === 'maya' ? 'M' : 'G' ?>
                                        </div>
                                        <div class="method-text">
                                            <span class="method-name"><?= esc($label) ?></span>
                                            <?php if ($isDefault): ?>
                                                <span class="method-badge">Default</span>
                                            <?php endif; ?>
                                        </div>
                                    </div>

                                    <input type="radio" name="cashout_method" value="<?= esc($code) ?>" <?= $isDefault ? 'checked' : '' ?>>
                                </label>
                            <?php endforeach; ?>
                        </div>

                        <div class="method-actions">
                            <button type="submit" class="btn btn-blue">Save Cash Out Method</button>
                            <button type="button" class="icon-submit-btn" id="openCashoutMethodChooser" title="Add Cash Out Method">+</button>
                        </div>
                    </form>
                </div>
            <?php endif; ?>

            <div class="section">
                <div class="section-title">Membership Status</div>

                <?php if ($isSeller && $isMembershipActive): ?>
                    <div class="membership-line">
                        <div class="membership-active"><?= esc($membershipLabel ?: 'Active') ?></div>
                        <div class="membership-date">
                            valid until <?= esc((string) ($membershipCard['valid_until'] ?? '—')) ?>
                        </div>
                    </div>

                    <div class="membership-card">
                        <div class="membership-card-brand">ByteMarket</div>
                        <div class="membership-card-title">
                            <?= esc((string) ($membershipCard['title'] ?? 'Seller Membership')) ?>
                        </div>

                        <div>
                            <span class="membership-price"><?= esc((string) ($membershipCard['price'] ?? '₱ 99.00')) ?></span>
                            <span class="membership-period"><?= esc((string) ($membershipCard['period'] ?? '/month')) ?></span>
                        </div>

                        <div class="membership-start">
                            started at <?= esc((string) ($membershipCard['started_at'] ?? '—')) ?>
                        </div>

                        <?php $features = is_array($membershipCard['features'] ?? null) ? $membershipCard['features'] : []; ?>
                        <?php if (!empty($features)): ?>
                            <ul class="membership-features">
                                <?php foreach ($features as $feature): ?>
                                    <li><?= esc((string) $feature) ?></li>
                                <?php endforeach; ?>
                            </ul>
                        <?php endif; ?>
                    </div>

                    <div class="membership-actions">
                        <button type="button" class="btn btn-red" id="openCancelMembershipModal">Cancel Membership</button>
                    </div>
                <?php else: ?>
                    <div class="membership-line">
                        <div class="membership-date">No active membership yet.</div>
                    </div>

                    <div class="membership-actions">
                        <a href="<?= base_url('subscription') ?>" class="btn btn-blue">Apply for Membership</a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php if (is_file(APPPATH . 'Views/footer.php')): ?>
    <?= $this->include('footer') ?>
<?php endif; ?>

<?php if ($isSeller && $isMembershipActive): ?>
    <div class="overlay" id="cancelMembershipOverlay">
        <div class="modal-box">
            <h3>Are you sure you want to cancel your membership?</h3>
            <p>
                There’s no refund for your payment after you already paid and accepted.
                Your seller membership will be cancelled once you confirm.
            </p>

            <div class="modal-actions">
                <button type="button" class="btn btn-blue" id="closeCancelMembershipModal">Back</button>

                <form action="<?= base_url('subscription/cancel') ?>" method="post" style="margin:0;">
                    <?= csrf_field() ?>
                    <button type="submit" class="btn btn-red">Confirm</button>
                </form>
            </div>
        </div>
    </div>
<?php endif; ?>

<div class="overlay" id="paymentMethodChooserOverlay">
    <div class="chooser-modal">
        <h3 class="chooser-title">What mode of payment do you prefer?</h3>

        <div class="chooser-list" id="paymentMethodChooserList">
            <button type="button" class="chooser-option" data-target-form="payment" data-method="gcash">
                <div class="chooser-option-left">
                    <span class="method-logo logo-gcash">G</span>
                    <span>GCash</span>
                </div>
            </button>

            <button type="button" class="chooser-option" data-target-form="payment" data-method="maya">
                <div class="chooser-option-left">
                    <span class="method-logo logo-maya">M</span>
                    <span>Maya</span>
                </div>
            </button>

            <button type="button" class="chooser-option is-disabled" data-disabled="1">
                <div class="chooser-option-left">
                    <span class="method-logo" style="color:#003087;">P</span>
                    <span>PayPal</span>
                </div>
                <span class="chooser-badge">Coming Soon</span>
            </button>

            <button type="button" class="chooser-option is-disabled" data-disabled="1">
                <div class="chooser-option-left">
                    <span class="method-logo" style="color:#2f80ed;">💳</span>
                    <span>Credit / Debit Card</span>
                </div>
                <span class="chooser-badge">Coming Soon</span>
            </button>
        </div>

        <div class="chooser-actions">
            <button type="button" class="btn btn-muted" id="closePaymentMethodChooser">Cancel</button>
            <button type="button" class="btn btn-green" id="continuePaymentMethodChooser" disabled>Continue</button>
        </div>
    </div>
</div>

<?php if ($isSeller): ?>
<div class="overlay" id="cashoutMethodChooserOverlay">
    <div class="chooser-modal">
        <h3 class="chooser-title">What cash out method do you prefer?</h3>

        <div class="chooser-list" id="cashoutMethodChooserList">
            <button type="button" class="chooser-option" data-target-form="cashout" data-method="gcash">
                <div class="chooser-option-left">
                    <span class="method-logo logo-gcash">G</span>
                    <span>GCash</span>
                </div>
            </button>

            <button type="button" class="chooser-option" data-target-form="cashout" data-method="maya">
                <div class="chooser-option-left">
                    <span class="method-logo logo-maya">M</span>
                    <span>Maya</span>
                </div>
            </button>

            <button type="button" class="chooser-option is-disabled" data-disabled="1">
                <div class="chooser-option-left">
                    <span class="method-logo" style="color:#6b7280;">🏦</span>
                    <span>Bank Transfer</span>
                </div>
                <span class="chooser-badge">Coming Soon</span>
            </button>

            <button type="button" class="chooser-option is-disabled" data-disabled="1">
                <div class="chooser-option-left">
                    <span class="method-logo" style="color:#6b7280;">📱</span>
                    <span>Other Wallet</span>
                </div>
                <span class="chooser-badge">Coming Soon</span>
            </button>
        </div>

        <div class="chooser-actions">
            <button type="button" class="btn btn-muted" id="closeCashoutMethodChooser">Cancel</button>
            <button type="button" class="btn btn-green" id="continueCashoutMethodChooser" disabled>Continue</button>
        </div>
    </div>
</div>
<?php endif; ?>

<div class="overlay" id="paymentMethodFormOverlay">
    <div class="chooser-form-box">
        <div class="chooser-form-header">
            <div>
                <h3 class="chooser-form-title" id="paymentMethodFormTitle">Payment Method</h3>
                <p class="chooser-form-subtitle">All payments are secure and encrypted</p>
            </div>
            <div class="security-badges">
                SSL<br>SECURED
            </div>
        </div>

        <form id="paymentMethodQuickAddForm">
            <div class="chooser-form-grid" id="paymentMethodDynamicFields"></div>

            <div class="chooser-actions">
                <button type="button" class="btn btn-muted" id="closePaymentMethodFormOverlay">Back</button>
                <button type="submit" class="btn btn-green">Add Payment Method</button>
            </div>
        </form>
    </div>
</div>

<?php if ($isSeller): ?>
<div class="overlay" id="cashoutMethodFormOverlay">
    <div class="chooser-form-box">
        <div class="chooser-form-header">
            <div>
                <h3 class="chooser-form-title" id="cashoutMethodFormTitle">Cash Out Method</h3>
                <p class="chooser-form-subtitle">All payout details are securely handled</p>
            </div>
            <div class="security-badges">
                SECURE<br>PAYOUT
            </div>
        </div>

        <form id="cashoutMethodQuickAddForm">
            <div class="chooser-form-grid" id="cashoutMethodDynamicFields"></div>

            <div class="chooser-actions">
                <button type="button" class="btn btn-muted" id="closeCashoutMethodFormOverlay">Back</button>
                <button type="submit" class="btn btn-green">Add Cash Out Method</button>
            </div>
        </form>
    </div>
</div>
<?php endif; ?>

<script>
(() => {
    const radioGroups = document.querySelectorAll('input[type="radio"][name="payment_method"], input[type="radio"][name="cashout_method"]');

    radioGroups.forEach(radio => {
        radio.addEventListener('change', () => {
            const groupName = radio.name;
            const groupRadios = document.querySelectorAll(`input[type="radio"][name="${groupName}"]`);

            groupRadios.forEach(item => {
                const card = item.closest('.method-card');
                if (!card) return;

                if (item.checked) {
                    card.classList.add('is-selected');
                } else {
                    card.classList.remove('is-selected');
                }
            });
        });
    });

    const openCancelBtn = document.getElementById('openCancelMembershipModal');
    const closeCancelBtn = document.getElementById('closeCancelMembershipModal');
    const cancelOverlay = document.getElementById('cancelMembershipOverlay');

    if (openCancelBtn && cancelOverlay) {
        openCancelBtn.addEventListener('click', () => cancelOverlay.classList.add('show'));
    }

    if (closeCancelBtn && cancelOverlay) {
        closeCancelBtn.addEventListener('click', () => cancelOverlay.classList.remove('show'));
    }

    if (cancelOverlay) {
        cancelOverlay.addEventListener('click', (event) => {
            if (event.target === cancelOverlay) {
                cancelOverlay.classList.remove('show');
            }
        });
    }

    function setupChooser(config) {
        const openBtn = document.getElementById(config.openBtnId);
        const chooserOverlay = document.getElementById(config.chooserOverlayId);
        const chooserList = document.getElementById(config.chooserListId);
        const closeChooserBtn = document.getElementById(config.closeChooserBtnId);
        const continueBtn = document.getElementById(config.continueBtnId);
        const formOverlay = document.getElementById(config.formOverlayId);
        const closeFormBtn = document.getElementById(config.closeFormBtnId);
        const formTitle = document.getElementById(config.formTitleId);
        const dynamicFields = document.getElementById(config.dynamicFieldsId);
        const quickAddForm = document.getElementById(config.quickAddFormId);
        const targetForm = document.getElementById(config.targetFormId);
        const targetRadioName = config.targetRadioName;
        const targetSubmitSelector = config.targetSubmitSelector;

        if (!openBtn || !chooserOverlay || !chooserList || !continueBtn || !formOverlay || !dynamicFields || !quickAddForm || !targetForm) {
            return;
        }

        let selectedMethod = '';

        function renderFields(method) {
            if (method === 'gcash') {
                formTitle.textContent = config.gcashTitle;
                dynamicFields.innerHTML = `
                    <div class="chooser-field">
                        <label>Account Name</label>
                        <input type="text" placeholder="Enter account name" required>
                    </div>
                    <div class="chooser-field">
                        <label>GCash Number</label>
                        <input type="text" placeholder="09XXXXXXXXX" required>
                    </div>
                    <div class="chooser-note">
                        This will set GCash as your selected ${config.methodLabel.toLowerCase()}.
                    </div>
                `;
                return;
            }

            if (method === 'maya') {
                formTitle.textContent = config.mayaTitle;
                dynamicFields.innerHTML = `
                    <div class="chooser-field">
                        <label>Account Name</label>
                        <input type="text" placeholder="Enter account name" required>
                    </div>
                    <div class="chooser-field">
                        <label>Maya Number</label>
                        <input type="text" placeholder="09XXXXXXXXX" required>
                    </div>
                    <div class="chooser-note">
                        This will set Maya as your selected ${config.methodLabel.toLowerCase()}.
                    </div>
                `;
                return;
            }

            dynamicFields.innerHTML = '';
        }

        openBtn.addEventListener('click', () => {
            selectedMethod = '';
            continueBtn.disabled = true;
            chooserList.querySelectorAll('.chooser-option').forEach(item => item.classList.remove('is-selected'));
            chooserOverlay.classList.add('show');
        });

        closeChooserBtn?.addEventListener('click', () => {
            chooserOverlay.classList.remove('show');
        });

        chooserOverlay.addEventListener('click', (event) => {
            if (event.target === chooserOverlay) {
                chooserOverlay.classList.remove('show');
            }
        });

        chooserList.querySelectorAll('.chooser-option').forEach(option => {
            if (option.dataset.disabled === '1') {
                option.addEventListener('click', () => {
                    alert('This method is not yet available in the current system.');
                });
                return;
            }

            option.addEventListener('click', () => {
                chooserList.querySelectorAll('.chooser-option').forEach(item => item.classList.remove('is-selected'));
                option.classList.add('is-selected');
                selectedMethod = option.dataset.method || '';
                continueBtn.disabled = selectedMethod === '';
            });
        });

        continueBtn.addEventListener('click', () => {
            if (!selectedMethod) return;
            renderFields(selectedMethod);
            chooserOverlay.classList.remove('show');
            formOverlay.classList.add('show');
        });

        closeFormBtn?.addEventListener('click', () => {
            formOverlay.classList.remove('show');
            chooserOverlay.classList.add('show');
        });

        formOverlay.addEventListener('click', (event) => {
            if (event.target === formOverlay) {
                formOverlay.classList.remove('show');
            }
        });

        quickAddForm.addEventListener('submit', (event) => {
            event.preventDefault();

            if (!selectedMethod) {
                return;
            }

            const targetRadio = targetForm.querySelector(`input[type="radio"][name="${targetRadioName}"][value="${selectedMethod}"]`);
            if (targetRadio) {
                targetRadio.checked = true;
                targetRadio.dispatchEvent(new Event('change', { bubbles: true }));
            }

            formOverlay.classList.remove('show');

            const submitBtn = targetForm.querySelector(targetSubmitSelector);
            if (submitBtn) {
                submitBtn.click();
            } else {
                targetForm.submit();
            }
        });
    }

    setupChooser({
        openBtnId: 'openPaymentMethodChooser',
        chooserOverlayId: 'paymentMethodChooserOverlay',
        chooserListId: 'paymentMethodChooserList',
        closeChooserBtnId: 'closePaymentMethodChooser',
        continueBtnId: 'continuePaymentMethodChooser',
        formOverlayId: 'paymentMethodFormOverlay',
        closeFormBtnId: 'closePaymentMethodFormOverlay',
        formTitleId: 'paymentMethodFormTitle',
        dynamicFieldsId: 'paymentMethodDynamicFields',
        quickAddFormId: 'paymentMethodQuickAddForm',
        targetFormId: 'paymentMethodForm',
        targetRadioName: 'payment_method',
        targetSubmitSelector: 'button[type="submit"].btn-blue',
        gcashTitle: 'Payment Method: GCash',
        mayaTitle: 'Payment Method: Maya',
        methodLabel: 'Payment Method'
    });

    setupChooser({
        openBtnId: 'openCashoutMethodChooser',
        chooserOverlayId: 'cashoutMethodChooserOverlay',
        chooserListId: 'cashoutMethodChooserList',
        closeChooserBtnId: 'closeCashoutMethodChooser',
        continueBtnId: 'continueCashoutMethodChooser',
        formOverlayId: 'cashoutMethodFormOverlay',
        closeFormBtnId: 'closeCashoutMethodFormOverlay',
        formTitleId: 'cashoutMethodFormTitle',
        dynamicFieldsId: 'cashoutMethodDynamicFields',
        quickAddFormId: 'cashoutMethodQuickAddForm',
        targetFormId: 'cashoutMethodForm',
        targetRadioName: 'cashout_method',
        targetSubmitSelector: 'button[type="submit"].btn-blue',
        gcashTitle: 'Cash Out Method: GCash',
        mayaTitle: 'Cash Out Method: Maya',
        methodLabel: 'Cash Out Method'
    });
})();
</script>
</body>
</html>