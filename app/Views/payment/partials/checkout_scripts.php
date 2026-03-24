<script>
(() => {
    const state = {
        checkoutType: <?= json_encode($checkoutType ?? 'cart') ?>,
        selectedMethod: <?= json_encode($defaultMethod ?? 'gcash') ?>,
        selectedLabel: 'GCash',
        selectedDesc: 'Fast wallet checkout',
        selectedBadge: 'G',
        selectedBrandColor: '#0057d9',
        selectedProcessingTitle: 'Your payment is processing',
        selectedProcessingMessage: 'Thank you for your patience.',
        selectedSuccessHint: 'Paid via GCash',

        markPaidUrl: <?= json_encode($markPaidUrl ?? '') ?>,
        createSessionUrl: <?= json_encode($createSessionUrl ?? '') ?>,
        cancelUrl: <?= json_encode($cancelUrl ?? '') ?>,
        successRedirectUrl: <?= json_encode($successRedirectUrl ?? ($myOrdersUrl ?? '')) ?>,
        csrfTokenName: <?= json_encode($csrfTokenName ?? csrf_token()) ?>,
        csrfHash: <?= json_encode($csrfHash ?? csrf_hash()) ?>,
    };

    const methodConfigs = {};
    <?php foreach (($paymentMethods ?? []) as $method): ?>
    methodConfigs[<?= json_encode($method['code']) ?>] = {
        code: <?= json_encode($method['code']) ?>,
        label: <?= json_encode($method['label'] ?? '') ?>,
        description: <?= json_encode($method['description'] ?? '') ?>,
        badge: <?= json_encode($method['badge'] ?? strtoupper(substr($method['label'] ?? '?', 0, 1))) ?>,
        brand_color: <?= json_encode($method['brand_color'] ?? '#444444') ?>,
        processing_title: <?= json_encode($method['processing_title'] ?? 'Your payment is processing') ?>,
        processing_message: <?= json_encode($method['processing_message'] ?? 'Thank you for your patience.') ?>,
        success_hint: <?= json_encode($method['success_hint'] ?? '') ?>,
    };
    <?php endforeach; ?>

    const detailsView = document.getElementById('detailsView');
    const methodsView = document.getElementById('methodsView');

    const methodOptions = Array.from(document.querySelectorAll('.method-option'));
    const btnConfirmMethod = document.getElementById('btnConfirmMethod');
    const btnOpenMethods = document.getElementById('btnOpenMethods');
    const btnPayNow = document.getElementById('btnPayNow');

    const selectedMethodBadge = document.getElementById('selectedMethodBadge');
    const selectedMethodLabel = document.getElementById('selectedMethodLabel');
    const selectedMethodDesc = document.getElementById('selectedMethodDesc');
    const selectedMethodHint = document.getElementById('selectedMethodHint');

    const processingOverlay = document.getElementById('processingOverlay');
    const processingTitleEl = document.getElementById('processingTitle');
    const processingMessageEl = document.getElementById('processingMessage');

    const cardOverlay = document.getElementById('cardOverlay');
    const btnCloseCardOverlay = document.getElementById('btnCloseCardOverlay');
    const btnCardPayNow = document.getElementById('btnCardPayNow');

    function getMethodMeta(code) {
        return methodConfigs[code] || {
            code,
            label: code,
            description: 'Selected payment method',
            badge: '?',
            brand_color: '#444444',
            processing_title: 'Your payment is processing',
            processing_message: 'Thank you for your patience.',
            success_hint: 'Payment completed'
        };
    }

    function openMethodsView() {
        if (detailsView) detailsView.classList.remove('is-active');
        if (methodsView) methodsView.classList.add('is-active');
        window.scrollTo({ top: 0, behavior: 'smooth' });
    }

    function openDetailsView() {
        if (methodsView) methodsView.classList.remove('is-active');
        if (detailsView) detailsView.classList.add('is-active');
        window.scrollTo({ top: 0, behavior: 'smooth' });
    }

    function openProcessingOverlay() {
        if (processingOverlay) processingOverlay.classList.add('show');
    }

    function closeProcessingOverlay() {
        if (processingOverlay) processingOverlay.classList.remove('show');
    }

    function openCardOverlay() {
        if (cardOverlay) cardOverlay.classList.add('show');
    }

    function closeCardOverlay() {
        if (cardOverlay) cardOverlay.classList.remove('show');
    }

    function updateSelectedUIByCode(code) {
        const meta = getMethodMeta(code);

        state.selectedMethod = meta.code || code;
        state.selectedLabel = meta.label || code;
        state.selectedDesc = meta.description || 'Selected payment method';
        state.selectedBadge = meta.badge || '?';
        state.selectedBrandColor = meta.brand_color || '#444444';
        state.selectedProcessingTitle = meta.processing_title || 'Your payment is processing';
        state.selectedProcessingMessage = meta.processing_message || 'Thank you for your patience.';
        state.selectedSuccessHint = meta.success_hint || 'Payment completed';

        methodOptions.forEach(option => {
            const optionCode = option.dataset.methodCode || '';
            const radio = option.querySelector('.method-radio');

            if (optionCode === state.selectedMethod) {
                option.classList.add('is-selected');
                if (radio) radio.classList.add('is-selected');
            } else {
                option.classList.remove('is-selected');
                if (radio) radio.classList.remove('is-selected');
            }
        });

        if (selectedMethodBadge) {
            selectedMethodBadge.textContent = state.selectedBadge;
            selectedMethodBadge.style.color = state.selectedBrandColor;
            selectedMethodBadge.style.borderColor = hexToRgba(state.selectedBrandColor, 0.25);
        }

        if (selectedMethodLabel) {
            selectedMethodLabel.textContent = state.selectedLabel;
        }

        if (selectedMethodDesc) {
            selectedMethodDesc.textContent = state.selectedDesc;
        }

        if (selectedMethodHint) {
            selectedMethodHint.textContent = state.selectedSuccessHint;
        }
    }

    function showProcessing(methodCode) {
        const meta = getMethodMeta(methodCode);

        if (processingTitleEl) {
            processingTitleEl.textContent = meta.processing_title || state.selectedProcessingTitle || 'Your payment is processing';
        }

        if (processingMessageEl) {
            processingMessageEl.textContent = meta.processing_message || state.selectedProcessingMessage || 'Thank you for your patience.';
        }

        openProcessingOverlay();
    }

    methodOptions.forEach(option => {
        option.addEventListener('click', () => {
            const code = option.dataset.methodCode || 'gcash';
            updateSelectedUIByCode(code);
        });
    });

    btnConfirmMethod?.addEventListener('click', () => {
        openDetailsView();
    });

    btnOpenMethods?.addEventListener('click', () => {
        openMethodsView();
    });

    btnPayNow?.addEventListener('click', async () => {
        if (state.checkoutType === 'seller_membership') {
            if (state.selectedMethod === 'card') {
                openCardOverlay();
                return;
            }

            await redirectToSellerMembershipCheckout();
            return;
        }

        if (state.selectedMethod === 'card') {
            openCardOverlay();
            return;
        }

        showProcessing(state.selectedMethod);
        await delay(1800);
        await markPaymentPaid();
    });

    btnCloseCardOverlay?.addEventListener('click', () => {
        closeCardOverlay();
    });

    btnCardPayNow?.addEventListener('click', async () => {
        const cardName = document.getElementById('cardName')?.value.trim() || '';
        const cardNumber = document.getElementById('cardNumber')?.value.trim() || '';
        const cardExpiry = document.getElementById('cardExpiry')?.value.trim() || '';
        const cardCvc = document.getElementById('cardCvc')?.value.trim() || '';

        if (!cardName || !cardNumber || !cardExpiry || !cardCvc) {
            alert('Please complete the card details first.');
            return;
        }

        closeCardOverlay();

        if (state.checkoutType === 'seller_membership') {
            await redirectToSellerMembershipCheckout();
            return;
        }

        showProcessing('card');
        await delay(1800);
        await markPaymentPaid();
    });

    async function redirectToSellerMembershipCheckout() {
        try {
            if (!state.createSessionUrl) {
                alert('Checkout session URL is missing.');
                return;
            }

            showProcessing(state.selectedMethod);

            const response = await fetch(state.createSessionUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': state.csrfHash
                },
                body: JSON.stringify({
                    payment_method: state.selectedMethod,
                    checkout_type: state.checkoutType,
                    [state.csrfTokenName]: state.csrfHash
                })
            });

            const rawText = await response.text();
            let data = null;

            try {
                data = JSON.parse(rawText);
            } catch (e) {
                closeProcessingOverlay();
                console.error('Non-JSON checkout response:', rawText);
                alert('Checkout request failed. Server did not return JSON.');
                return;
            }

            if (data && data.csrfHash) {
                state.csrfHash = data.csrfHash;
            }

            if (!response.ok || !data.success || !data.data?.checkout_url) {
                closeProcessingOverlay();
                alert(data.message || 'Unable to create checkout session.');
                return;
            }

            window.location.href = data.data.checkout_url;
        } catch (error) {
            closeProcessingOverlay();
            console.error('Checkout connection error:', error);
            alert('Unable to connect to payment checkout.');
        }
    }

    async function markPaymentPaid() {
        try {
            const formData = new FormData();
            formData.append(state.csrfTokenName, state.csrfHash);
            formData.append('payment_method', state.selectedMethod);
            formData.append('checkout_type', state.checkoutType);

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
                closeProcessingOverlay();
                alert(data.message || 'Payment could not be completed.');
                return;
            }

            window.location.href = data.redirect_url || state.successRedirectUrl;
        } catch (error) {
            closeProcessingOverlay();
            console.error('Payment error:', error);
            alert('Something went wrong while processing payment.');
        }
    }

    function delay(ms) {
        return new Promise(resolve => setTimeout(resolve, ms));
    }

    function hexToRgba(hex, alpha) {
        if (!hex || typeof hex !== 'string') return 'rgba(0,0,0,' + alpha + ')';

        let clean = hex.replace('#', '').trim();

        if (clean.length === 3) {
            clean = clean.split('').map(ch => ch + ch).join('');
        }

        const num = parseInt(clean, 16);
        if (Number.isNaN(num)) return 'rgba(0,0,0,' + alpha + ')';

        const r = (num >> 16) & 255;
        const g = (num >> 8) & 255;
        const b = num & 255;

        return `rgba(${r}, ${g}, ${b}, ${alpha})`;
    }

    updateSelectedUIByCode(state.selectedMethod || 'gcash');
})();
</script>