<?php
$isBuyer = ($userRole ?? 'buyer') === 'buyer';
$isSeller = ($userRole ?? '') === 'seller';
$isMembershipActive = ($membershipStatus ?? 'none') === 'active';

$paymentMethods = is_array($paymentMethods ?? null) ? $paymentMethods : [];
$cashOutMethods = is_array($cashOutMethods ?? null) ? $cashOutMethods : [];
$emailAddress = trim((string) ($emailAddress ?? ''));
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
            background: #f5f6f8;
            color: #1f2937;
        }

        .settings-page {
            max-width: 1120px;
            margin: 28px auto 40px;
            background: #fff;
            border: 1px solid #e5e7eb;
            box-shadow: 0 8px 24px rgba(0,0,0,.04);
            position: relative;
            overflow: hidden;
        }

        .settings-page::before,
        .settings-page::after {
            content: "";
            position: absolute;
            pointer-events: none;
            opacity: .12;
        }

        .settings-page::before {
            width: 160px;
            height: 160px;
            border-radius: 50%;
            background: #a9c4ef;
            right: 70px;
            top: 120px;
        }

        .settings-page::after {
            width: 120px;
            height: 10px;
            background: #9fd8ae;
            right: 70px;
            top: 280px;
            transform: rotate(-30deg);
            border-radius: 8px;
        }

        .settings-inner {
            position: relative;
            z-index: 1;
        }

        .settings-header {
            padding: 28px 32px 8px;
        }

        .settings-title {
            margin: 0;
            font-size: 28px;
            font-weight: 800;
            color: #111827;
        }

        .settings-subtitle {
            margin-top: 6px;
            color: #6b7280;
            font-size: 14px;
        }

        .flash-stack {
            display: grid;
            gap: 12px;
            margin: 0 32px 24px;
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

        .settings-section {
            padding: 28px 32px;
            border-top: 1px solid #e5e7eb;
        }

        .settings-section-title {
            font-size: 18px;
            font-weight: 700;
            margin-bottom: 6px;
        }

        .settings-section-helper {
            font-size: 12px;
            color: #6b7280;
            margin-bottom: 16px;
            line-height: 1.5;
            max-width: 520px;
        }

        .grid-2 {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 14px;
            max-width: 760px;
        }

        .grid-1 {
            display: grid;
            gap: 10px;
            max-width: 420px;
        }

        .input {
            height: 44px;
            border: 1px solid #d1d5db;
            border-radius: 8px;
            padding: 0 14px;
            font-size: 14px;
            background: #fff;
            width: 100%;
        }

        .input[readonly] {
            background: #f3f4f6;
        }

        .btn {
            margin-top: 14px;
            border: 0;
            border-radius: 8px;
            padding: 11px 16px;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
            transition: .18s ease;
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

        .btn-green {
            background: #28a745;
            color: #fff;
        }

        .summary-card {
            margin-top: 10px;
            border: 1px solid #dbe7f6;
            background: #f8fbff;
            border-radius: 12px;
            padding: 16px;
            max-width: 520px;
            line-height: 1.7;
            font-size: 14px;
        }

        .method-grid {
            display: flex;
            gap: 14px;
            flex-wrap: wrap;
        }

        .method-card {
            width: 190px;
            min-height: 58px;
            border: 1px solid #d1d5db;
            border-radius: 12px;
            background: #fff;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 12px 14px;
            transition: .18s ease;
            cursor: pointer;
        }

        .method-card:hover {
            border-color: #bfc9d7;
            transform: translateY(-1px);
        }

        .method-card.is-selected {
            border-color: #7bc67e;
            box-shadow: 0 0 0 3px rgba(40, 167, 69, .10);
        }

        .method-card-left {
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
            border: 1px solid #e5e7eb;
            background: #fff;
        }

        .logo-gcash { color: #0057d9; }
        .logo-maya { color: #22c55e; }

        .method-name {
            font-size: 14px;
            font-weight: 600;
        }

        .method-badge {
            font-size: 10px;
            color: #28a745;
            font-weight: 700;
            margin-top: 2px;
            text-transform: uppercase;
        }

        .method-card input[type="radio"] {
            accent-color: #28a745;
        }

        @media (max-width: 768px) {
            .settings-page {
                margin: 0;
                border-left: 0;
                border-right: 0;
                box-shadow: none;
            }

            .settings-header,
            .settings-section {
                padding: 22px 16px;
            }

            .flash-stack {
                margin: 0 16px 20px;
            }

            .grid-2 {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>

<?= $this->include('header') ?>

<?php
$flashSuccess = session()->getFlashdata('success');
$flashError = session()->getFlashdata('error');
$flashInfo = session()->getFlashdata('info');
$flashErrors = session()->getFlashdata('errors');
if (!is_array($flashErrors)) {
    $flashErrors = [];
}
?>

<div class="settings-page">
    <div class="settings-inner">
        <div class="settings-header">
            <h1 class="settings-title">Account Settings</h1>
            <div class="settings-subtitle">
                Manage your account details, payment preferences, and membership status.
            </div>
        </div>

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

        <div class="settings-section">
            <div class="settings-section-title">Email Address</div>
            <div class="settings-section-helper">
                Update your account email address.
            </div>

            <form action="<?= base_url('subscription/update_email') ?>" method="post">
                <?= csrf_field() ?>
                <div class="grid-2">
                    <input class="input" type="text" value="<?= esc($emailAddress) ?>" readonly>
                    <input class="input" type="email" name="new_email" placeholder="Enter new email" required>
                </div>
                <button type="submit" class="btn btn-blue">Save Email Address</button>
            </form>
        </div>

        <div class="settings-section">
            <div class="settings-section-title">Password</div>
            <div class="settings-section-helper">
                Update your password securely.
            </div>

            <form action="<?= base_url('subscription/update_password') ?>" method="post">
                <?= csrf_field() ?>
                <div class="grid-1">
                    <input class="input" type="password" name="current_password" placeholder="Current Password" required>
                    <input class="input" type="password" name="new_password" placeholder="Enter New Password" required>
                    <input class="input" type="password" name="confirm_password" placeholder="Confirm Password" required>
                </div>
                <button type="submit" class="btn btn-blue">Save Password</button>
            </form>
        </div>

        <div class="settings-section">
            <div class="settings-section-title">Payment Method</div>
            <div class="settings-section-helper">
                Manage your preferred payment method.
            </div>

            <form action="<?= base_url('subscription/update_payment_method') ?>" method="post">
                <?= csrf_field() ?>

                <div class="method-grid">
                    <?php foreach ($paymentMethods as $method): ?>
                        <?php
                            $code = strtolower(trim((string) ($method['code'] ?? '')));
                            $label = (string) ($method['label'] ?? ucfirst($code));
                            $isDefault = (bool) ($method['is_default'] ?? false);
                        ?>
                        <label class="method-card <?= $isDefault ? 'is-selected' : '' ?>">
                            <div class="method-card-left">
                                <div class="method-logo <?= $code === 'maya' ? 'logo-maya' : 'logo-gcash' ?>">
                                    <?= $code === 'maya' ? 'M' : 'G' ?>
                                </div>
                                <div>
                                    <div class="method-name"><?= esc($label) ?></div>
                                    <?php if ($isDefault): ?>
                                        <div class="method-badge">Default</div>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <input type="radio" name="payment_method" value="<?= esc($code) ?>" <?= $isDefault ? 'checked' : '' ?>>
                        </label>
                    <?php endforeach; ?>
                </div>

                <button type="submit" class="btn btn-blue">Add Payment Method</button>
            </form>
        </div>

        <?php if ($isSeller): ?>
            <div class="settings-section">
                <div class="settings-section-title">Cash Out Method</div>
                <div class="settings-section-helper">
                    Choose how you want to receive payouts.
                </div>

                <form action="<?= base_url('subscription/update_cashout') ?>" method="post">
                    <?= csrf_field() ?>

                    <div class="method-grid">
                        <?php foreach ($cashOutMethods as $method): ?>
                            <?php
                                $code = strtolower(trim((string) ($method['code'] ?? '')));
                                $label = (string) ($method['label'] ?? ucfirst($code));
                                $isDefault = (bool) ($method['is_default'] ?? false);
                            ?>
                            <label class="method-card <?= $isDefault ? 'is-selected' : '' ?>">
                                <div class="method-card-left">
                                    <div class="method-logo <?= $code === 'maya' ? 'logo-maya' : 'logo-gcash' ?>">
                                        <?= $code === 'maya' ? 'M' : 'G' ?>
                                    </div>
                                    <div>
                                        <div class="method-name"><?= esc($label) ?></div>
                                        <?php if ($isDefault): ?>
                                            <div class="method-badge">Default</div>
                                        <?php endif; ?>
                                    </div>
                                </div>

                                <input type="radio" name="cashout_method" value="<?= esc($code) ?>" <?= $isDefault ? 'checked' : '' ?>>
                            </label>
                        <?php endforeach; ?>
                    </div>

                    <button type="submit" class="btn btn-blue">Save Cash Out Method</button>
                </form>
            </div>
        <?php endif; ?>

        <div class="settings-section">
            <div class="settings-section-title">Membership Status</div>
            <div class="settings-section-helper">
                View your current seller membership status.
            </div>

            <div class="summary-card">
                <strong>Status:</strong> <?= esc($membershipLabel ?? 'None') ?><br>
                <strong>Role:</strong> <?= esc(ucfirst((string) ($userRole ?? 'buyer'))) ?><br>
                <?php if (!empty($membershipCard['valid_until'] ?? '')): ?>
                    <strong>Valid Until:</strong> <?= esc((string) $membershipCard['valid_until']) ?>
                <?php endif; ?>
            </div>

            <?php if ($isBuyer || !$isMembershipActive): ?>
                <div style="margin-top:14px;">
                    <a href="<?= base_url('subscription') ?>" class="btn btn-green">
                        Apply for Membership
                    </a>
                </div>
            <?php else: ?>
                <div style="margin-top:14px;">
                    <a href="<?= base_url('subscription') ?>" class="btn btn-blue">
                        Manage Subscription
                    </a>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php if (is_file(APPPATH . 'Views/footer.php')): ?>
    <?= $this->include('footer') ?>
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
})();
</script>
<?= view('footer') ?>
</body>
</html>