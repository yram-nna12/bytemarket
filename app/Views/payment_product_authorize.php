<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Details</title>
    <style>
        :root {
            --blue: #2f80ed;
            --green: #28a745;
            --green-dark: #21903a;
            --text: #202124;
            --muted: #6b7280;
            --line: #e5e7eb;
            --bg: #f7f8fa;
            --card: #ffffff;
            --shadow: 0 10px 30px rgba(0,0,0,.08);
            --radius: 18px;
        }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            font-family: Arial, Helvetica, sans-serif;
            background: var(--bg);
            color: var(--text);
        }

        .page {
            min-height: 100vh;
            padding: 24px;
        }

        .shell {
            max-width: 980px;
            margin: 0 auto;
        }

        .panel {
            background: var(--card);
            border-radius: 24px;
            box-shadow: var(--shadow);
            overflow: hidden;
            border: 1px solid #eef0f3;
        }

        .topbar {
            height: 56px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 18px;
            border-bottom: 1px solid var(--line);
            background: #fff;
        }

        .brand {
            font-weight: 800;
            color: var(--blue);
            font-size: 18px;
        }

        .search {
            flex: 1;
            max-width: 460px;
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
            gap: 10px;
            color: #777;
            font-size: 13px;
        }

        .avatar {
            width: 28px;
            height: 28px;
            border-radius: 50%;
            background: linear-gradient(135deg, #2f80ed, #f2994a);
        }

        .content {
            padding: 26px 28px 0;
            position: relative;
        }

        .decor-1, .decor-2, .decor-3 {
            position: absolute;
            opacity: .12;
            pointer-events: none;
        }

        .decor-1 {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            background: #9cc2f5;
            right: 42px;
            top: 90px;
        }

        .decor-2 {
            width: 90px;
            height: 10px;
            background: #91d0a7;
            transform: rotate(-25deg);
            right: 30px;
            top: 210px;
            border-radius: 8px;
        }

        .decor-3 {
            width: 80px;
            height: 10px;
            background: #91d0a7;
            transform: rotate(60deg);
            left: 90px;
            bottom: 140px;
            border-radius: 8px;
        }

        .section {
            display: none;
        }

        .section.active {
            display: block;
        }

        .title {
            margin: 6px 0 2px;
            font-size: 48px;
            line-height: 1;
            font-weight: 800;
            color: var(--blue);
            letter-spacing: -.02em;
        }

        .subtitle {
            font-size: 24px;
            font-weight: 700;
            margin: 0 0 6px;
        }

        .helper {
            font-size: 14px;
            color: var(--muted);
            margin-bottom: 20px;
        }

        .divider {
            height: 1px;
            background: var(--line);
            margin: 16px 0 20px;
        }

        .method-groups {
            display: grid;
            gap: 18px;
            padding-bottom: 22px;
        }

        .group-title {
            font-size: 15px;
            color: var(--muted);
            margin-bottom: 10px;
        }

        .payment-option {
            width: 100%;
            border: 1px solid #dfe4ea;
            background: #fff;
            border-radius: 999px;
            min-height: 62px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 18px;
            cursor: pointer;
            transition: .18s ease;
        }

        .payment-option:hover {
            border-color: #b8c6d8;
            transform: translateY(-1px);
        }

        .payment-option.selected {
            border-color: #7bc67e;
            box-shadow: 0 0 0 3px rgba(40, 167, 69, .08);
        }

        .payment-option-left {
            display: flex;
            align-items: center;
            gap: 12px;
            text-align: left;
        }

        .payment-logo {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            display: grid;
            place-items: center;
            font-weight: 800;
            font-size: 13px;
            border: 1px solid #e5e7eb;
            background: #fff;
        }

        .payment-logo.gcash { color: #0057d9; }
        .payment-logo.maya { color: #17b169; }
        .payment-logo.paypal { color: #003087; }
        .payment-logo.card { color: #444; }

        .payment-text strong {
            display: block;
            font-size: 16px;
        }

        .payment-text span {
            display: block;
            font-size: 12px;
            color: #808791;
            margin-top: 2px;
        }

        .radio-dot {
            width: 18px;
            height: 18px;
            border-radius: 50%;
            border: 2px solid #9aa4b2;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex: 0 0 18px;
        }

        .radio-dot::after {
            content: "";
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: transparent;
        }

        .payment-option.selected .radio-dot {
            border-color: var(--green);
        }

        .payment-option.selected .radio-dot::after {
            background: var(--green);
        }

        .confirm-wrap {
            display: flex;
            justify-content: center;
            padding: 10px 0 26px;
        }

        .btn {
            border: 0;
            border-radius: 10px;
            cursor: pointer;
            font-weight: 700;
            transition: .18s ease;
        }

        .btn:hover { transform: translateY(-1px); }

        .btn-confirm {
            min-width: 124px;
            height: 42px;
            background: var(--green);
            color: #fff;
        }

        .btn-confirm:hover { background: var(--green-dark); }

        .details-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 18px;
            padding-bottom: 20px;
        }

        .product-row {
            display: grid;
            grid-template-columns: 88px 1fr auto;
            gap: 16px;
            align-items: center;
        }

        .product-image {
            width: 88px;
            height: 72px;
            border-radius: 8px;
            object-fit: cover;
            border: 1px solid var(--line);
            background: #f3f4f6;
        }

        .product-image.placeholder {
            display: grid;
            place-items: center;
            color: #9aa0a6;
            font-size: 12px;
            font-weight: 700;
        }

        .product-meta strong {
            display: block;
            font-size: 18px;
            margin-bottom: 4px;
        }

        .product-meta span {
            font-size: 14px;
            color: var(--muted);
        }

        .product-qty {
            font-size: 16px;
            color: #333;
            white-space: nowrap;
            align-self: start;
            padding-top: 2px;
        }

        .payment-method-card {
            margin-top: 10px;
            display: grid;
            grid-template-columns: 1fr auto;
            gap: 16px;
            align-items: center;
        }

        .method-view {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .change-btn {
            background: var(--blue);
            color: #fff;
            height: 36px;
            padding: 0 14px;
            border-radius: 8px;
        }

        .bottom-bar {
            margin-top: 22px;
            background: #f1f2f4;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            padding: 18px 28px;
            flex-wrap: wrap;
        }

        .total-box small {
            display: block;
            color: var(--muted);
            font-size: 14px;
            margin-bottom: 4px;
        }

        .total-box strong {
            font-size: 26px;
        }

        .action-row {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        .btn-secondary {
            min-width: 120px;
            height: 42px;
            background: var(--blue);
            color: #fff;
            border-radius: 8px;
        }

        .btn-primary {
            min-width: 120px;
            height: 42px;
            background: var(--green);
            color: #fff;
            border-radius: 8px;
        }

        .footer {
            height: 72px;
            border-top: 1px solid var(--line);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 28px;
            font-size: 12px;
            color: #555;
            background: #fff;
        }

        .footer-links {
            display: flex;
            gap: 14px;
            font-weight: 700;
        }

        .notice-box {
            margin-top: 16px;
            border-radius: 14px;
            padding: 14px 16px;
            background: #eff6ff;
            border: 1px solid #dbeafe;
            color: #1e3a8a;
            font-size: 13px;
        }

        .overlay {
            position: fixed;
            inset: 0;
            background: rgba(17, 24, 39, .38);
            display: none;
            align-items: center;
            justify-content: center;
            padding: 20px;
            z-index: 50;
        }

        .overlay.show {
            display: flex;
        }

        .modal {
            width: 100%;
            max-width: 520px;
            background: #fff;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0,0,0,.18);
            padding: 26px;
            position: relative;
        }

        .modal h3 {
            margin: 0 0 8px;
            font-size: 22px;
        }

        .modal p {
            margin: 0;
            color: var(--muted);
            font-size: 14px;
        }

        .close-x {
            position: absolute;
            right: 14px;
            top: 12px;
            border: 0;
            background: transparent;
            font-size: 24px;
            line-height: 1;
            cursor: pointer;
            color: #6b7280;
        }

        .processing-box {
            text-align: center;
            padding-top: 10px;
        }

        .brand-circle {
            width: 92px;
            height: 92px;
            border-radius: 50%;
            display: grid;
            place-items: center;
            margin: 22px auto 0;
            font-size: 42px;
            font-weight: 800;
            color: #0057d9;
            border: 4px solid #dbeafe;
        }

        .spinner {
            width: 38px;
            height: 38px;
            border: 4px solid #dbeafe;
            border-top-color: var(--blue);
            border-radius: 50%;
            margin: 18px auto 0;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }

        .card-form {
            display: grid;
            gap: 14px;
            margin-top: 18px;
        }

        .field label {
            display: block;
            font-size: 12px;
            color: #6b7280;
            margin-bottom: 6px;
            font-weight: 700;
        }

        .field input {
            width: 100%;
            height: 42px;
            border: 1px solid var(--line);
            border-radius: 8px;
            padding: 0 12px;
            font-size: 14px;
        }

        .row-2 {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
        }

        .card-pay-wrap {
            display: flex;
            justify-content: center;
            margin-top: 8px;
        }

        .success-view {
            text-align: center;
            padding: 8px 0;
        }

        .success-check {
            width: 68px;
            height: 68px;
            border-radius: 50%;
            background: #eaf8ee;
            color: var(--green);
            display: grid;
            place-items: center;
            font-size: 34px;
            font-weight: 800;
            margin: 10px auto 14px;
        }

        .success-title {
            font-size: 28px;
            font-weight: 800;
            margin-bottom: 6px;
        }

        .success-copy {
            color: var(--muted);
            font-size: 14px;
            margin-bottom: 20px;
        }

        .success-meta {
            text-align: left;
            margin: 18px auto 0;
            max-width: 320px;
            background: #f9fafb;
            border: 1px solid var(--line);
            border-radius: 14px;
            padding: 14px 16px;
            display: grid;
            gap: 8px;
            font-size: 14px;
        }

        .success-meta .line {
            display: flex;
            justify-content: space-between;
            gap: 10px;
        }

        .muted {
            color: var(--muted);
        }

        .hidden {
            display: none !important;
        }

        @media (max-width: 768px) {
            .page { padding: 12px; }
            .content { padding: 18px 16px 0; }
            .title { font-size: 38px; }
            .product-row {
                grid-template-columns: 72px 1fr;
            }
            .product-qty {
                grid-column: 2;
                padding-top: 0;
            }
            .payment-method-card {
                grid-template-columns: 1fr;
            }
            .bottom-bar {
                padding: 16px;
            }
            .footer {
                padding: 0 16px;
                flex-direction: column;
                justify-content: center;
                gap: 8px;
                height: auto;
                padding-top: 14px;
                padding-bottom: 14px;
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

                <section id="section-method" class="section active">
                    <h1 class="title">Payment <span style="color:#34a853;">Methods</span></h1>
                    <div class="subtitle"></div>
                    <div class="helper">All payments are secure and encrypted</div>

                    <div class="method-groups">
                        <?php
                            $groups = [];
                            foreach (($paymentMethods ?? []) as $method) {
                                $groups[$method['group']][] = $method;
                            }
                        ?>

                        <?php foreach ($groups as $groupLabel => $groupMethods): ?>
                            <div>
                                <div class="group-title"><?= esc($groupLabel) ?></div>

                                <?php foreach ($groupMethods as $method): ?>
                                    <?php $isSelected = (($defaultMethod ?? 'gcash') === ($method['code'] ?? '')); ?>
                                    <button
                                        type="button"
                                        class="payment-option <?= $isSelected ? 'selected' : '' ?>"
                                        data-method-code="<?= esc($method['code']) ?>"
                                        data-method-label="<?= esc($method['label']) ?>"
                                        data-method-desc="<?= esc($method['description'] ?? '') ?>"
                                    >
                                        <div class="payment-option-left">
                                            <div class="payment-logo <?= esc($method['code']) ?>">
                                                <?php if (($method['code'] ?? '') === 'gcash'): ?>G<?php endif; ?>
                                                <?php if (($method['code'] ?? '') === 'maya'): ?>M<?php endif; ?>
                                                <?php if (($method['code'] ?? '') === 'paypal'): ?>P<?php endif; ?>
                                                <?php if (($method['code'] ?? '') === 'card'): ?>💳<?php endif; ?>
                                            </div>
                                            <div class="payment-text">
                                                <strong><?= esc($method['label']) ?></strong>
                                                <span><?= esc($method['description'] ?? '') ?></span>
                                            </div>
                                        </div>
                                        <span class="radio-dot"></span>
                                    </button>
                                <?php endforeach; ?>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <div class="confirm-wrap">
                        <button type="button" class="btn btn-confirm" id="btnConfirmMethod">Confirm</button>
                    </div>
                </section>

                <section id="section-details" class="section">
                    <h1 class="title">Payment Details</h1>
                    <div class="subtitle">Order Confirmation</div>
                    <div class="helper">All payments are secure and encrypted</div>

                    <div class="divider"></div>

                    <div class="details-grid">
                        <div>
                            <div class="group-title">Product/s</div>

                            <?php if (!empty($items)): ?>
                                <?php foreach ($items as $item): ?>
                                    <div class="product-row" style="margin-bottom:18px;">
                                        <?php if (!empty($item['preview_url'])): ?>
                                            <img
                                                src="<?= esc($item['preview_url']) ?>"
                                                alt="<?= esc($item['title']) ?>"
                                                class="product-image"
                                            >
                                        <?php else: ?>
                                            <div class="product-image placeholder">No Image</div>
                                        <?php endif; ?>

                                        <div class="product-meta">
                                            <strong><?= esc($item['title'] ?: 'Product') ?></strong>
                                            <span>₱<?= number_format((float) ($item['unit_price'] ?? 0), 2) ?></span>
                                        </div>

                                        <div class="product-qty">
                                            <?= (int) ($item['quantity'] ?? 1) ?>x
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <div class="notice-box">
                                    No order items were found for this pending payment session.
                                </div>
                            <?php endif; ?>
                        </div>

                        <div>
                            <div class="group-title">Payment Method</div>

                            <div class="payment-method-card">
                                <div class="method-view">
                                    <div id="detailMethodLogo" class="payment-logo gcash">G</div>
                                    <div class="payment-text">
                                        <strong id="detailMethodLabel">GCash</strong>
                                        <span id="detailMethodDesc">xxxx-xxx-x416</span>
                                    </div>
                                </div>

                                <button type="button" class="btn change-btn" id="btnChangeMethod">Change</button>
                            </div>
                        </div>
                    </div>

                    <div class="bottom-bar">
                        <div class="total-box">
                            <small>Total</small>
                            <strong>₱ <span id="totalAmountText"><?= esc($amount) ?></span></strong>
                        </div>

                        <div class="action-row">
                            <button type="button" class="btn btn-secondary" id="btnPayLater">PAY LATER</button>
                            <button type="button" class="btn btn-primary" id="btnPayNow">PAY NOW</button>
                        </div>
                    </div>
                </section>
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

<div class="overlay" id="processingOverlay">
    <div class="modal">
        <button type="button" class="close-x hidden" id="closeProcessing">×</button>

        <div id="processingContent" class="processing-box">
            <h3 id="processingTitle">Your payment is processing</h3>
            <p id="processingText">Thank you for your patience.</p>
            <div class="brand-circle" id="processingBadge">G</div>
            <div class="spinner"></div>
        </div>
    </div>
</div>

<div class="overlay" id="cardOverlay">
    <div class="modal">
        <button type="button" class="close-x" id="closeCardOverlay">×</button>

        <h3>Payment Method: Credit / Debit Card</h3>
        <p>All payments are secure and encrypted</p>

        <div class="card-form">
            <div class="field">
                <label for="cardName">Cardholder Name</label>
                <input id="cardName" type="text" placeholder="Juan Dela Cruz">
            </div>

            <div class="field">
                <label for="cardNumber">Card Number</label>
                <input id="cardNumber" type="text" inputmode="numeric" placeholder="4111 1111 1111 1111">
            </div>

            <div class="row-2">
                <div class="field">
                    <label for="cardExpiry">Expiry Date</label>
                    <input id="cardExpiry" type="text" inputmode="numeric" placeholder="MM/YY">
                </div>

                <div class="field">
                    <label for="cardCvc">CVV / CVC</label>
                    <input id="cardCvc" type="password" inputmode="numeric" placeholder="123">
                </div>
            </div>
        </div>

        <div class="card-pay-wrap">
            <button type="button" class="btn btn-primary" id="btnCardPayNow" style="min-width:160px;">PAY NOW</button>
        </div>
    </div>
</div>

<div class="overlay" id="successOverlay">
    <div class="modal">
        <div class="success-view">
            <div class="success-check">✓</div>
            <div class="success-title">Your payment is <span style="color:var(--green);">SUCCESSFUL</span></div>
            <div class="success-copy">
                Receipt will be sent both to email and chat threads.
            </div>

            <div class="success-meta">
                <div class="line">
                    <span class="muted">Order Number</span>
                    <strong><?= esc($orderNumber) ?></strong>
                </div>
                <div class="line">
                    <span class="muted">Amount</span>
                    <strong>₱<?= esc($amount) ?></strong>
                </div>
                <div class="line">
                    <span class="muted">Method</span>
                    <strong id="successMethodText">GCash</strong>
                </div>
            </div>

            <div style="margin-top:20px;">
                <button type="button" class="btn btn-primary" id="btnGoToOrders" style="min-width:170px;">GO TO MY ORDERS</button>
            </div>
        </div>
    </div>
</div>

<script>
(() => {
    const state = {
        selectedMethod: <?= json_encode($defaultMethod ?? 'gcash') ?>,
        selectedLabel: 'GCash',
        selectedDesc: 'xxxx-xxx-x416',
        markPaidUrl: <?= json_encode($markPaidUrl ?? '') ?>,
        cancelUrl: <?= json_encode($cancelUrl ?? '') ?>,
        myOrdersUrl: <?= json_encode($myOrdersUrl ?? '') ?>,
        csrfTokenName: <?= json_encode($csrfTokenName ?? csrf_token()) ?>,
        csrfHash: <?= json_encode($csrfHash ?? csrf_hash()) ?>,
    };

    const sectionMethod = document.getElementById('section-method');
    const sectionDetails = document.getElementById('section-details');

    const methodButtons = Array.from(document.querySelectorAll('.payment-option'));
    const btnConfirmMethod = document.getElementById('btnConfirmMethod');
    const btnChangeMethod = document.getElementById('btnChangeMethod');
    const btnPayNow = document.getElementById('btnPayNow');
    const btnPayLater = document.getElementById('btnPayLater');

    const detailMethodLogo = document.getElementById('detailMethodLogo');
    const detailMethodLabel = document.getElementById('detailMethodLabel');
    const detailMethodDesc = document.getElementById('detailMethodDesc');

    const processingOverlay = document.getElementById('processingOverlay');
    const processingTitle = document.getElementById('processingTitle');
    const processingText = document.getElementById('processingText');
    const processingBadge = document.getElementById('processingBadge');

    const cardOverlay = document.getElementById('cardOverlay');
    const closeCardOverlay = document.getElementById('closeCardOverlay');
    const btnCardPayNow = document.getElementById('btnCardPayNow');

    const successOverlay = document.getElementById('successOverlay');
    const successMethodText = document.getElementById('successMethodText');
    const btnGoToOrders = document.getElementById('btnGoToOrders');

    function methodMeta(code) {
        switch (code) {
            case 'gcash':
                return { label: 'GCash', desc: 'xxxx-xxx-x416', badge: 'G', logoClass: 'gcash' };
            case 'maya':
                return { label: 'Maya', desc: '', badge: 'M', logoClass: 'maya' };
            case 'paypal':
                return { label: 'PayPal', desc: '', badge: 'P', logoClass: 'paypal' };
            case 'card':
                return { label: 'Credit / Debit Card', desc: '', badge: '💳', logoClass: 'card' };
            default:
                return { label: code, desc: '', badge: '?', logoClass: 'card' };
        }
    }

    function updateSelectedUI(button) {
        methodButtons.forEach(btn => btn.classList.remove('selected'));
        button.classList.add('selected');

        state.selectedMethod = button.dataset.methodCode || 'gcash';

        const meta = methodMeta(state.selectedMethod);
        state.selectedLabel = button.dataset.methodLabel || meta.label;
        state.selectedDesc = button.dataset.methodDesc || meta.desc;

        detailMethodLogo.textContent = meta.badge;
        detailMethodLogo.className = 'payment-logo ' + meta.logoClass;
        detailMethodLabel.textContent = state.selectedLabel;
        detailMethodDesc.textContent = state.selectedDesc || 'Selected payment method';
    }

    methodButtons.forEach(button => {
        button.addEventListener('click', () => updateSelectedUI(button));
        if (button.classList.contains('selected')) {
            updateSelectedUI(button);
        }
    });

    btnConfirmMethod.addEventListener('click', () => {
        sectionMethod.classList.remove('active');
        sectionDetails.classList.add('active');
        window.scrollTo({ top: 0, behavior: 'smooth' });
    });

    btnChangeMethod.addEventListener('click', () => {
        sectionDetails.classList.remove('active');
        sectionMethod.classList.add('active');
        window.scrollTo({ top: 0, behavior: 'smooth' });
    });

    btnPayLater.addEventListener('click', () => {
        window.location.href = state.cancelUrl;
    });

    btnPayNow.addEventListener('click', async () => {
        if (state.selectedMethod === 'card') {
            cardOverlay.classList.add('show');
            return;
        }

        showProcessing(state.selectedMethod);
        await delay(1800);
        await markPaymentPaid();
    });

    closeCardOverlay.addEventListener('click', () => {
        cardOverlay.classList.remove('show');
    });

    btnCardPayNow.addEventListener('click', async () => {
        const cardName = document.getElementById('cardName').value.trim();
        const cardNumber = document.getElementById('cardNumber').value.trim();
        const cardExpiry = document.getElementById('cardExpiry').value.trim();
        const cardCvc = document.getElementById('cardCvc').value.trim();

        if (!cardName || !cardNumber || !cardExpiry || !cardCvc) {
            alert('Please complete the card details first.');
            return;
        }

        cardOverlay.classList.remove('show');
        showProcessing('card');
        await delay(1800);
        await markPaymentPaid();
    });

    btnGoToOrders.addEventListener('click', () => {
        window.location.href = state.myOrdersUrl;
    });

    function showProcessing(methodCode) {
        const meta = methodMeta(methodCode);
        processingTitle.textContent = methodCode === 'card'
            ? 'Your card payment is processing'
            : 'Your payment is processing';

        processingText.textContent = methodCode === 'card'
            ? 'Please wait while we securely authorize your card.'
            : 'Thank you for your patience.';

        processingBadge.textContent = meta.badge;
        processingBadge.style.color = methodCode === 'maya' ? '#17b169'
            : methodCode === 'paypal' ? '#003087'
            : methodCode === 'card' ? '#444'
            : '#0057d9';

        processingOverlay.classList.add('show');
    }

    function showSuccess() {
        successMethodText.textContent = state.selectedLabel;
        processingOverlay.classList.remove('show');
        successOverlay.classList.add('show');
    }

    async function markPaymentPaid() {
        try {
            const formData = new FormData();
            formData.append(state.csrfTokenName, state.csrfHash);
            formData.append('payment_method', state.selectedMethod);

            const response = await fetch(state.markPaidUrl, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            });

            const data = await response.json();

            if (data && data.csrfHash) {
                state.csrfHash = data.csrfHash;
            }

            if (!response.ok || !data.success) {
                processingOverlay.classList.remove('show');
                alert(data.message || 'Payment could not be completed.');
                return;
            }

            showSuccess();
        } catch (error) {
            processingOverlay.classList.remove('show');
            alert('Something went wrong while processing payment.');
        }
    }

    function delay(ms) {
        return new Promise(resolve => setTimeout(resolve, ms));
    }
})();
</script>
</body>
</html>