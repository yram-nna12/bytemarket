<section id="section-details" class="section">
    <h1 class="title"><?= esc($detailsTitle ?? 'Payment Details') ?></h1>
    <div class="subtitle"><?= esc($detailsSubtitle ?? 'Order Confirmation') ?></div>
    <div class="helper"><?= esc($detailsHelper ?? 'All payments are secure and encrypted') ?></div>

    <div class="divider"></div>

    <div class="details-grid">
        <div>
            <div class="group-title"><?= esc($productsLabel ?? 'Product/s') ?></div>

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
                    <?= esc($emptyItemsMessage ?? 'No order items were found for this pending payment session.') ?>
                </div>
            <?php endif; ?>
        </div>

        <div>
            <div class="group-title"><?= esc($paymentMethodLabel ?? 'Payment Method') ?></div>

            <div class="payment-method-card">
                <div class="method-view">
                    <div id="detailMethodLogo" class="payment-logo gcash" style="color:#0057d9;">G</div>
                    <div class="payment-text">
                        <strong id="detailMethodLabel">GCash</strong>
                        <span id="detailMethodDesc">xxxx-xxx-x416</span>
                        <span id="detailMethodHint" style="margin-top:4px;">Fast wallet checkout</span>
                    </div>
                </div>

                <button type="button" class="btn change-btn" id="btnChangeMethod">
                    <?= esc($changeMethodLabel ?? 'Change') ?>
                </button>
            </div>
        </div>
    </div>

    <div class="bottom-bar">
        <div class="total-box">
            <small><?= esc($totalLabel ?? 'Total') ?></small>
            <strong>₱ <span id="totalAmountText"><?= esc($amount) ?></span></strong>
        </div>

        <div class="action-row">
            <button type="button" class="btn btn-secondary" id="btnPayLater">
                <?= esc($payLaterLabel ?? 'PAY LATER') ?>
            </button>
            <button type="button" class="btn btn-primary" id="btnPayNow">
                <?= esc($payNowLabel ?? 'PAY NOW') ?>
            </button>
        </div>
    </div>
</section>