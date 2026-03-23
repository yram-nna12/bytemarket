<div class="overlay" id="processingOverlay">
    <div class="modal">
        <button type="button" class="close-x hidden" id="closeProcessing">×</button>

        <div id="processingContent" class="processing-box">
            <h3 id="processingTitle"><?= esc($processingTitle ?? 'Your payment is processing') ?></h3>
            <p id="processingText"><?= esc($processingMessage ?? 'Thank you for your patience.') ?></p>
            <div class="brand-circle" id="processingBadge">G</div>

            <div id="walletInstructionBox" class="notice-box hidden" style="margin-top:18px; text-align:left;">
                <strong id="walletInstructionTitle">Next step</strong>
                <div id="walletInstructionText" style="margin-top:6px;">
                    Please confirm this payment in your selected wallet app.
                </div>
            </div>

            <div class="spinner"></div>
        </div>
    </div>
</div>

<div class="overlay" id="cardOverlay">
    <div class="modal">
        <button type="button" class="close-x" id="closeCardOverlay">×</button>

        <h3><?= esc($cardModalTitle ?? 'Payment Method: Credit / Debit Card') ?></h3>
        <p><?= esc($cardModalHelper ?? 'All payments are secure and encrypted') ?></p>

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
            <button type="button" class="btn btn-primary" id="btnCardPayNow" style="min-width:160px;">
                <?= esc($cardPayNowLabel ?? 'PAY NOW') ?>
            </button>
        </div>
    </div>
</div>

<div class="overlay" id="successOverlay">
    <div class="modal">
        <div class="success-view">
            <div class="success-check">✓</div>
            <div class="success-title"><?= esc($successTitle ?? 'Your payment is SUCCESSFUL') ?></div>
            <div class="success-copy">
                <?= esc($successMessage ?? 'Receipt will be sent both to email and chat threads.') ?>
            </div>

            <div class="success-meta">
                <div class="line">
                    <span class="muted"><?= esc($successOrderLabel ?? 'Order Number') ?></span>
                    <strong><?= esc($orderNumber) ?></strong>
                </div>
                <div class="line">
                    <span class="muted"><?= esc($successAmountLabel ?? 'Amount') ?></span>
                    <strong>₱<?= esc($amount) ?></strong>
                </div>
                <div class="line">
                    <span class="muted"><?= esc($successMethodLabel ?? 'Method') ?></span>
                    <strong id="successMethodText">GCash</strong>
                </div>
            </div>

            <div style="margin-top:20px;">
                <button type="button" class="btn btn-primary" id="btnGoToOrders" style="min-width:170px;">
                    <?= esc($successButtonLabel ?? 'GO TO MY ORDERS') ?>
                </button>
            </div>
        </div>
    </div>
</div>