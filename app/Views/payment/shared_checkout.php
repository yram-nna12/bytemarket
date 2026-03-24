<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc(($pageTitle ?? 'Payment') . ' ' . ($pageTitleAccent ?? '')) ?></title>
    <?php include(APPPATH . 'Views/payment/partials/checkout_styles.php'); ?>
</head>
<body>

<?php include(APPPATH . 'Views/header.php'); ?>

<main class="checkout-page">
    <div class="checkout-container">
        <div class="checkout-content">

            <?php
                $methodMap = [];
                foreach (($paymentMethods ?? []) as $method) {
                    $methodMap[$method['code']] = $method;
                }

                $defaultMethodConfig = $methodMap[$defaultMethod ?? 'gcash'] ?? reset($paymentMethods);
                $defaultMethodLabel = $defaultMethodConfig['label'] ?? 'GCash';
                $defaultMethodDescription = $defaultMethodConfig['description'] ?? 'Fast wallet checkout';
                $defaultMethodBadge = $defaultMethodConfig['badge'] ?? strtoupper(substr($defaultMethodLabel, 0, 1));
                $defaultMethodBrandColor = $defaultMethodConfig['brand_color'] ?? '#0057d9';
                $defaultProcessingTitle = $defaultMethodConfig['processing_title'] ?? ($processingTitle ?? 'Your payment is processing');
                $defaultProcessingMessage = $defaultMethodConfig['processing_message'] ?? ($processingMessage ?? 'Thank you for your patience.');
                $defaultSuccessHint = $defaultMethodConfig['success_hint'] ?? ('Paid via ' . $defaultMethodLabel);
            ?>

            <section class="checkout-panel">
                <div class="checkout-main">

                    <div id="detailsView" class="checkout-view is-active">
                        <section class="hero-section">
                            <h1 class="hero-title">
                                <span><?= esc($pageTitle ?? 'Payment') ?></span>
                                <span class="accent"><?= esc($pageTitleAccent ?? 'Methods') ?></span>
                            </h1>

                            <?php if (!empty($pageSubtitle ?? '')): ?>
                                <p class="hero-subtitle"><?= esc($pageSubtitle) ?></p>
                            <?php endif; ?>

                            <?php if (!empty($pageHelper ?? '')): ?>
                                <p class="hero-helper"><?= esc($pageHelper) ?></p>
                            <?php endif; ?>
                        </section>

                        <section class="details-section">
                            <div class="section-header">
                                <h2><?= esc($detailsTitle ?? 'Payment Details') ?></h2>
                                <?php if (!empty($detailsSubtitle ?? '')): ?>
                                    <p><?= esc($detailsSubtitle) ?></p>
                                <?php endif; ?>
                                <?php if (!empty($detailsHelper ?? '')): ?>
                                    <small><?= esc($detailsHelper) ?></small>
                                <?php endif; ?>
                            </div>

                            <div class="checkout-card">
                                <div class="line-label"><?= esc($productsLabel ?? 'Products') ?></div>

                                <?php foreach (($items ?? []) as $item): ?>
                                    <div class="product-row">
                                        <div class="product-thumb">
                                            <?php if (!empty($item['preview_url'])): ?>
                                                <img src="<?= esc($item['preview_url']) ?>" alt="<?= esc($item['title']) ?>">
                                            <?php else: ?>
                                                <span>No Image</span>
                                            <?php endif; ?>
                                        </div>

                                        <div class="product-meta">
                                            <div class="product-title"><?= esc($item['title']) ?></div>
                                            <div class="product-price">₱<?= esc(number_format((float) ($item['subtotal'] ?? 0), 2)) ?></div>
                                        </div>

                                        <div class="product-qty">
                                            <?= esc(($item['quantity'] ?? 1) . 'x') ?>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>

                            <div class="checkout-card payment-summary-card">
                                <div class="line-label"><?= esc($paymentMethodLabel ?? 'Payment Method') ?></div>

                                <div class="method-summary">
                                    <div class="method-left">
                                        <div class="method-badge" id="selectedMethodBadge"><?= esc($defaultMethodBadge) ?></div>
                                        <div class="method-texts">
                                            <div class="method-title" id="selectedMethodLabel"><?= esc($defaultMethodLabel) ?></div>
                                            <div class="method-desc" id="selectedMethodDesc"><?= esc($defaultMethodDescription) ?></div>
                                            <div class="method-hint" id="selectedMethodHint"><?= esc($defaultSuccessHint) ?></div>
                                        </div>
                                    </div>

                                    <button type="button" class="change-method-btn" id="btnOpenMethods">
                                        <?= esc($changeMethodLabel ?? 'Change') ?>
                                    </button>
                                </div>
                            </div>

                            <div class="checkout-total-bar">
                                <div>
                                    <div class="total-label"><?= esc($totalLabel ?? 'Total') ?></div>
                                    <div class="total-amount">₱ <?= esc($amount ?? '0.00') ?></div>
                                </div>

                                <div class="checkout-actions">
                                    <a href="<?= esc($cancelUrl ?? '#') ?>" class="btn btn-secondary">
                                        <?= esc($payLaterLabel ?? 'Cancel') ?>
                                    </a>
                                    <button type="button" class="btn btn-primary" id="btnPayNow">
                                        <?= esc($payNowLabel ?? 'Pay Now') ?>
                                    </button>
                                </div>
                            </div>
                        </section>
                    </div>

                    <div id="methodsView" class="checkout-view">
                        <section class="hero-section">
                            <h1 class="hero-title">
                                <span><?= esc($pageTitle ?? 'Payment') ?></span>
                                <span class="accent"><?= esc($pageTitleAccent ?? 'Methods') ?></span>
                            </h1>

                            <?php if (!empty($pageHelper ?? '')): ?>
                                <p class="hero-helper"><?= esc($pageHelper) ?></p>
                            <?php endif; ?>
                        </section>

                        <section class="methods-section">
                            <?php
                                $groupedMethods = [];
                                foreach (($paymentMethods ?? []) as $method) {
                                    $group = $method['group'] ?? 'Payment Methods';
                                    $groupedMethods[$group][] = $method;
                                }
                            ?>

                            <?php foreach ($groupedMethods as $groupName => $groupMethods): ?>
                                <div class="method-group">
                                    <div class="method-group-title"><?= esc($groupName) ?></div>

                                    <?php foreach ($groupMethods as $method): ?>
                                        <?php
                                            $badge = $method['badge'] ?? strtoupper(substr($method['label'], 0, 1));
                                            $selected = (($defaultMethod ?? 'gcash') === $method['code']);
                                        ?>
                                        <label class="method-option <?= $selected ? 'is-selected' : '' ?>" data-method-code="<?= esc($method['code']) ?>">
                                            <div class="method-option-left">
                                                <div class="method-badge"><?= esc($badge) ?></div>
                                                <div class="method-option-texts">
                                                    <div class="method-option-title"><?= esc($method['label']) ?></div>
                                                    <div class="method-option-desc"><?= esc($method['description'] ?? '') ?></div>
                                                </div>
                                            </div>

                                            <div class="method-option-right">
                                                <span class="method-radio <?= $selected ? 'is-selected' : '' ?>"></span>
                                            </div>
                                        </label>
                                    <?php endforeach; ?>
                                </div>
                            <?php endforeach; ?>

                            <div class="method-confirm-wrap">
                                <button type="button" class="btn btn-primary" id="btnConfirmMethod">
                                    <?= esc($confirmButtonLabel ?? 'Confirm') ?>
                                </button>
                            </div>
                        </section>
                    </div>
                </div>
            </section>
        </div>
    </div>
</main>

<div class="overlay" id="processingOverlay">
    <div class="overlay-card">
        <h3 id="processingTitle"><?= esc($defaultProcessingTitle) ?></h3>
        <p id="processingMessage"><?= esc($defaultProcessingMessage) ?></p>
    </div>
</div>

<div class="overlay" id="cardOverlay">
    <div class="overlay-card card-form-card">
        <h3><?= esc($cardProcessingTitle ?? 'Card Payment') ?></h3>
        <p><?= esc($cardProcessingMessage ?? 'Enter your card details to continue.') ?></p>

        <div class="card-form-grid">
            <input type="text" id="cardName" placeholder="Cardholder Name">
            <input type="text" id="cardNumber" placeholder="Card Number">
            <input type="text" id="cardExpiry" placeholder="MM/YY">
            <input type="text" id="cardCvc" placeholder="CVC">
        </div>

        <div class="overlay-actions">
            <button type="button" class="btn btn-secondary" id="btnCloseCardOverlay">Cancel</button>
            <button type="button" class="btn btn-primary" id="btnCardPayNow">Pay Now</button>
        </div>
    </div>
</div>

<?php include(APPPATH . 'Views/footer.php'); ?>
<?php include(APPPATH . 'Views/payment/partials/checkout_scripts.php'); ?>

</body>
</html>