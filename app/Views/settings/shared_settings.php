<?php
$isBuyer = ($userRole ?? 'buyer') === 'buyer';
$isSeller = ($userRole ?? '') === 'seller';
$isMembershipActive = ($membershipStatus ?? 'none') === 'active';

$paymentMethods = is_array($paymentMethods ?? null) ? $paymentMethods : [];
$cashOutMethods = is_array($cashOutMethods ?? null) ? $cashOutMethods : [];
$membershipCard = is_array($membershipCard ?? null) ? $membershipCard : [];

$emailAddress = trim((string) ($emailAddress ?? ''));
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Settings</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap');

        :root {
            --blue: #2f80ed;
            --green: #28a745;
            --green-dark: #21903a;
            --red: #e53935;
            --text: #202124;
            --muted: #6b7280;
            --line: #e5e7eb;
            --bg: #f7f8fa;
            --card: #ffffff;
            --shadow: 0 10px 30px rgba(0,0,0,.08);
        }

        * {
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            margin: 0;
            background: var(--bg);
            color: var(--text);
        }

        .page {
            min-height: 100vh;
            padding: 18px;
        }

        .shell {
            max-width: 1120px;
            margin: 0 auto;
        }

        .panel {
            background: #fff;
            border: 1px solid #eef0f3;
            box-shadow: var(--shadow);
            overflow: hidden;
        }

        .topbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 12px 18px;
            border-bottom: 1px solid var(--line);
            background: #fff;
        }

        .brand {
            font-weight: 800;
            color: var(--blue);
            font-size: 16px;
        }

        .search {
            flex: 1;
            max-width: 520px;
            margin: 0 18px;
            height: 34px;
            border-radius: 999px;
            border: 1px solid var(--line);
            background: #f4f5f7;
            padding: 0 14px;
            color: #666;
            font-size: 13px;
        }

        .top-actions {
            display: flex;
            align-items: center;
            gap: 12px;
            color: #777;
            font-size: 13px;
        }

        .avatar {
            width: 28px;
            height: 28px;
            border-radius: 50%;
            background: linear-gradient(135deg, #2f80ed, #f2994a);
        }

        .nav-tabs {
            display: flex;
            flex-wrap: nowrap;
            overflow-x: auto;
            background: #000;
            color: #fff;
        }

        .nav-tab {
            min-width: 96px;
            text-align: center;
            padding: 10px 8px;
            font-size: 10px;
            line-height: 1.15;
            border-right: 1px solid rgba(255,255,255,.08);
            white-space: normal;
        }

        .content {
            position: relative;
            padding: 34px 44px 24px;
            min-height: 720px;
        }

        .decor-1, .decor-2, .decor-3, .decor-4 {
            position: absolute;
            opacity: .12;
            pointer-events: none;
        }

        .decor-1 {
            width: 110px;
            height: 110px;
            border-radius: 50%;
            background: #9cc2f5;
            right: 42px;
            top: 34px;
        }

        .decor-2 {
            width: 120px;
            height: 10px;
            background: #91d0a7;
            transform: rotate(-30deg);
            right: 56px;
            top: 220px;
            border-radius: 8px;
        }

        .decor-3 {
            width: 100px;
            height: 10px;
            background: #91d0a7;
            transform: rotate(65deg);
            left: 100px;
            bottom: 130px;
            border-radius: 8px;
        }

        .decor-4 {
            width: 140px;
            height: 140px;
            border-radius: 50%;
            background: #a6c4ef;
            right: 110px;
            bottom: 80px;
        }

        .section {
            position: relative;
            z-index: 1;
            margin-bottom: 28px;
        }

        .section + .section {
            padding-top: 18px;
            border-top: 1px solid var(--line);
        }

        .flash-stack {
    position: relative;
    z-index: 2;
    display: grid;
    gap: 12px;
    margin-bottom: 22px;
}

.flash {
    border-radius: 10px;
    padding: 14px 16px;
    font-size: 13px;
    line-height: 1.5;
    border: 1px solid transparent;
    box-shadow: 0 6px 18px rgba(0,0,0,.04);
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
    font-size: 13px;
}

.flash ul {
    margin: 8px 0 0;
    padding-left: 18px;
}

.flash li + li {
    margin-top: 4px;
}

        .section-title {
            font-size: 18px;
            font-weight: 700;
            margin-bottom: 4px;
        }

        .section-helper {
            font-size: 11px;
            color: var(--muted);
            margin-bottom: 16px;
            max-width: 420px;
            line-height: 1.4;
        }

        .row {
            display: flex;
            gap: 22px;
            flex-wrap: wrap;
            align-items: center;
        }

        .field-group {
            display: grid;
            gap: 10px;
            margin-bottom: 14px;
            max-width: 360px;
        }

        .field-group.inline-2 {
            grid-template-columns: 1fr 1fr;
            max-width: 640px;
        }

        .input {
            width: 100%;
            min-width: 180px;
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
            cursor: pointer;
            font-weight: 600;
            font-size: 11px;
            line-height: 1;
            padding: 10px 14px;
            transition: .18s ease;
        }

        .btn:hover {
            transform: translateY(-1px);
        }

        .btn-blue {
            background: #2f80ed;
            color: #fff;
        }

        .btn-green {
            background: var(--green);
            color: #fff;
        }

        .btn-red {
            background: var(--red);
            color: #fff;
        }

        .method-grid {
            display: flex;
            gap: 18px;
            flex-wrap: wrap;
            align-items: center;
        }

        .method-card {
            width: 170px;
            min-height: 48px;
            border: 1px solid #dddddd;
            border-radius: 10px;
            background: #fff;
            box-shadow: 0 3px 8px rgba(0,0,0,.04);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 10px 14px;
        }

        .method-card:hover {
    transform: translateY(-1px);
    border-color: #bfc9d7;
}

.method-card.is-selected {
    border-color: #7bc67e;
    box-shadow: 0 0 0 3px rgba(40, 167, 69, .10), 0 6px 16px rgba(0,0,0,.05);
}

.method-card.is-selected .method-name {
    font-weight: 700;
}

.method-card input[type="radio"] {
    accent-color: #28a745;
}

.method-card.is-selected .method-badge {
    color: #28a745;
}

        .method-card-left {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .method-logo {
            width: 28px;
            height: 28px;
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

        .method-name {
            font-size: 14px;
            font-weight: 500;
        }

        .method-badge {
            font-size: 8px;
            color: #b1b1b1;
            text-transform: uppercase;
            font-weight: 700;
        }

        .add-method-btn {
            width: 28px;
            height: 28px;
            border-radius: 50%;
            border: 2px solid #2f80ed;
            background: transparent;
            color: #2f80ed;
            display: grid;
            place-items: center;
            font-size: 20px;
            line-height: 1;
            cursor: pointer;
        }

        .membership-wrap {
            display: flex;
            flex-direction: column;
            gap: 14px;
            align-items: flex-start;
        }

        .membership-status-line {
            display: flex;
            align-items: baseline;
            gap: 8px;
            flex-wrap: wrap;
        }

        .membership-active {
            color: var(--green);
            font-weight: 700;
            font-size: 18px;
        }

        .membership-date {
            color: #666;
            font-size: 11px;
        }

        .membership-card {
            width: 180px;
            border-radius: 10px;
            background: linear-gradient(180deg, #0d1b4c 0%, #08122f 100%);
            color: #fff;
            padding: 14px;
            box-shadow: 0 10px 24px rgba(0,0,0,.12);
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

        .footer {
            height: 76px;
            border-top: 1px solid var(--line);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 34px;
            font-size: 11px;
            color: #555;
            background: #fff;
        }

        .footer-links {
            display: flex;
            gap: 14px;
            font-weight: 700;
        }

        .overlay {
            position: fixed;
            inset: 0;
            background: rgba(17, 24, 39, .32);
            display: none;
            align-items: center;
            justify-content: center;
            padding: 20px;
            z-index: 60;
        }

        .overlay.show {
            display: flex;
        }

        .modal {
            width: 100%;
            max-width: 390px;
            background: #fff;
            border-radius: 14px;
            box-shadow: 0 18px 48px rgba(0,0,0,.18);
            padding: 26px 24px 22px;
            text-align: center;
        }

        .modal-title {
            font-size: 24px;
            font-weight: 700;
            margin-bottom: 8px;
        }

        .modal-copy {
            font-size: 13px;
            color: #555;
            line-height: 1.45;
            margin-bottom: 18px;
        }

        @media (max-width: 768px) {
            .page {
                padding: 10px;
            }

            .content {
                padding: 24px 18px 20px;
            }

            .field-group.inline-2 {
                grid-template-columns: 1fr;
                max-width: 360px;
            }

            .footer {
                height: auto;
                padding: 16px 18px;
                flex-direction: column;
                gap: 10px;
            }

            .nav-tab {
                min-width: 88px;
            }
        }
    </style>
</head>
<body>
<div class="page">
    <div class="shell">
        <div class="panel">
            <div class="topbar">
                <div class="brand">ByteMarket</div>
                <input class="search" type="text" placeholder="Search" readonly>
                <div class="top-actions">
                    <span>🛒</span>
                    <span>🏠</span>
                    <div class="avatar"></div>
                </div>
            </div>

            <div class="nav-tabs">
                <div class="nav-tab">Templates</div>
                <div class="nav-tab">Study & Productivity</div>
                <div class="nav-tab">Design Assets</div>
                <div class="nav-tab">E-books</div>
                <div class="nav-tab">Printables</div>
                <div class="nav-tab">Presentation Slides</div>
                <div class="nav-tab">Marketing Materials</div>
                <div class="nav-tab">Business & Finance Tools</div>
                <div class="nav-tab">Creative Packs</div>
            </div>

            <div class="content">
                <div class="decor-1"></div>
                <div class="decor-2"></div>
                <div class="decor-3"></div>
                <div class="decor-4"></div>

                <?php
$flashSuccess = session()->getFlashdata('success');
$flashError = session()->getFlashdata('error');
$flashInfo = session()->getFlashdata('info');
$flashErrors = session()->getFlashdata('errors');

if (!is_array($flashErrors)) {
    $flashErrors = [];
}
?>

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

        <div class="field-group inline-2">
            <input
                type="text"
                class="input"
                value="<?= esc($emailAddress !== '' ? $emailAddress : 'example@gmail.com') ?>"
                placeholder="example@gmail.com"
                readonly
            >
            <input
                type="email"
                name="new_email"
                class="input"
                placeholder="Enter New Email for Update"
                required
            >
        </div>

        <button type="submit" class="btn btn-blue">Save Email Address</button>
    </form>
</div>

                <div class="section">
    <div class="section-title">Password</div>
    <div class="section-helper">
        *Enter new password for updating the current password<br>
        *For security, choose a strong password
    </div>

    <form action="<?= base_url('subscription/update_password') ?>" method="post">
        <?= csrf_field() ?>

        <div class="field-group">
            <input type="password" name="current_password" class="input" placeholder="Current Password" required>
            <input type="password" name="new_password" class="input" placeholder="Enter New Password" required>
            <input type="password" name="confirm_password" class="input" placeholder="Confirm Password" required>
        </div>

        <button type="submit" class="btn btn-blue">Save Password</button>
    </form>
</div>
                <div class="section">
    <div class="section-title">Payment Method</div>

    <form action="<?= base_url('subscription/update_payment_method') ?>" method="post">
        <?= csrf_field() ?>

        <div class="method-grid">
            <?php foreach ($paymentMethods as $method): ?>
                <?php
                    $code = strtolower(trim((string) ($method['code'] ?? '')));
                    $label = (string) ($method['label'] ?? ucfirst($code));
                    $isDefault = (bool) ($method['is_default'] ?? false);
                ?>
                <label class="method-card <?= $isDefault ? 'is-selected' : '' ?>" style="cursor:pointer;">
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

                    <input
                        type="radio"
                        name="payment_method"
                        value="<?= esc($code) ?>"
                        <?= $isDefault ? 'checked' : '' ?>
                        style="transform: scale(1.1);"
                    >
                </label>
            <?php endforeach; ?>
        </div>

        <div style="margin-top:14px;">
            <button type="submit" class="btn btn-blue">Update Payment Method</button>
        </div>
    </form>
</div>

                <?php if ($isSeller): ?>
    <div class="section">
        <div class="section-title">Cash Out Method</div>

        <form action="<?= base_url('subscription/update_cashout') ?>" method="post">
            <?= csrf_field() ?>

            <div class="method-grid">
                <?php foreach ($cashOutMethods as $method): ?>
                    <?php
                        $code = strtolower(trim((string) ($method['code'] ?? '')));
                        $label = (string) ($method['label'] ?? ucfirst($code));
                        $isDefault = (bool) ($method['is_default'] ?? false);
                    ?>
                    <label class="method-card <?= $isDefault ? 'is-selected' : '' ?>" style="cursor:pointer;">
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

                        <input
                            type="radio"
                            name="cashout_method"
                            value="<?= esc($code) ?>"
                            <?= $isDefault ? 'checked' : '' ?>
                            style="transform: scale(1.1);"
                        >
                    </label>
                <?php endforeach; ?>
            </div>

            <div style="margin-top:14px;">
                <button type="submit" class="btn btn-blue">Save Cash Out Method</button>
            </div>
        </form>
    </div>
<?php endif; ?>

                <div class="section">
    <div class="section-title">Membership Status</div>

    <?php if ($isSeller && $isMembershipActive): ?>
        <div class="membership-wrap">
            <div class="membership-status-line">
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

            <button type="button" class="btn btn-red" id="openCancelMembershipModal">
                Cancel Membership
            </button>
        </div>
    <?php else: ?>
        <div class="membership-wrap">
            <form action="<?= base_url('subscription/activate') ?>" method="post">
                <?= csrf_field() ?>
                <button type="submit" class="btn btn-green">
                    Apply for Membership
                </button>
            </form>
        </div>
    <?php endif; ?>
</div>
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

<?php if ($isSeller && $isMembershipActive): ?>
    <div class="overlay" id="cancelMembershipOverlay">
        <div class="modal">
            <div class="modal-title">Are you sure you want to cancel your membership?</div>
            <div class="modal-copy">
                There’s no refund for your payment after you already paid and accepted.
                Take note all of your product will be removed from the product list by buyers.
            </div>

            <form action="<?= base_url('subscription/cancel') ?>" method="post">
                <?= csrf_field() ?>
                <button type="submit" class="btn btn-red">Confirm</button>
            </form>
        </div>
    </div>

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
        (() => {
            const openBtn = document.getElementById('openCancelMembershipModal');
            const overlay = document.getElementById('cancelMembershipOverlay');

            if (openBtn && overlay) {
                openBtn.addEventListener('click', () => {
                    overlay.classList.add('show');
                });

                overlay.addEventListener('click', (event) => {
                    if (event.target === overlay) {
                        overlay.classList.remove('show');
                    }
                });
            }
        })();
    </script>
<?php endif; ?>
</body>
</html>