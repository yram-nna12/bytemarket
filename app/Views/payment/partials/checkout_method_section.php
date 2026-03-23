<section id="section-method" class="section active">
    <h1 class="title">
        <?= esc($pageTitle ?? 'Payment') ?>
        <?php if (!empty($pageTitleAccent)): ?>
            <span style="color:#34a853;"><?= esc($pageTitleAccent) ?></span>
        <?php endif; ?>
    </h1>

    <?php if (!empty($pageSubtitle)): ?>
        <div class="subtitle"><?= esc($pageSubtitle) ?></div>
    <?php endif; ?>

    <div class="helper"><?= esc($pageHelper ?? 'All payments are secure and encrypted') ?></div>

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
                        data-method-badge="<?= esc($method['badge'] ?? '') ?>"
                        data-method-brand-color="<?= esc($method['brand_color'] ?? '#444444') ?>"
                        data-processing-title="<?= esc($method['processing_title'] ?? '') ?>"
                        data-processing-message="<?= esc($method['processing_message'] ?? '') ?>"
                        data-success-hint="<?= esc($method['success_hint'] ?? '') ?>"
                    >
                        <div class="payment-option-left">
                            <div
                                class="payment-logo <?= esc($method['code']) ?>"
                                style="color: <?= esc($method['brand_color'] ?? '#444444') ?>;"
                            >
                                <?= esc($method['badge'] ?? '?') ?>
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
        <button type="button" class="btn btn-confirm" id="btnConfirmMethod">
            <?= esc($confirmButtonLabel ?? 'Confirm') ?>
        </button>
    </div>
</section>