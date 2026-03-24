<script>
(() => {
    const state = {
    checkoutType: <?= json_encode($checkoutType ?? 'cart') ?>,
    selectedMethod: <?= json_encode($defaultMethod ?? 'gcash') ?>,
    selectedLabel: 'GCash',
    selectedDesc: 'xxxx-xxx-x416',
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
    const detailMethodHint = document.getElementById('detailMethodHint');

    const processingOverlay = document.getElementById('processingOverlay');
    const processingTitle = document.getElementById('processingTitle');
    const processingText = document.getElementById('processingText');
    const processingBadge = document.getElementById('processingBadge');
    const walletInstructionBox = document.getElementById('walletInstructionBox');
    const walletInstructionTitle = document.getElementById('walletInstructionTitle');
    const walletInstructionText = document.getElementById('walletInstructionText');

    const cardOverlay = document.getElementById('cardOverlay');
    const closeCardOverlay = document.getElementById('closeCardOverlay');
    const btnCardPayNow = document.getElementById('btnCardPayNow');

    const successOverlay = document.getElementById('successOverlay');
    const successMethodText = document.getElementById('successMethodText');
    const btnGoToOrders = document.getElementById('btnGoToOrders');

    function methodMeta(code) {
        switch (code) {
            case 'gcash':
                return {
                    label: 'GCash',
                    desc: 'xxxx-xxx-x416',
                    badge: 'G',
                    brandColor: '#0057d9',
                    logoClass: 'gcash',
                    processingTitle: 'Redirecting to GCash',
                    processingMessage: 'Please wait while we connect to your GCash payment flow.',
                    successHint: 'Paid via GCash',
                    instructionTitle: 'GCash authorization',
                    instructionText: 'Open your GCash app and confirm the payment request.',
                };
            case 'maya':
                return {
                    label: 'Maya',
                    desc: '',
                    badge: 'M',
                    brandColor: '#16a34a',
                    logoClass: 'maya',
                    processingTitle: 'Redirecting to Maya',
                    processingMessage: 'Please wait while we connect to your Maya wallet.',
                    successHint: 'Paid via Maya',
                    instructionTitle: 'Maya authorization',
                    instructionText: 'Approve this payment in your Maya app to continue.',
                };
            case 'paypal':
                return {
                    label: 'PayPal',
                    desc: '',
                    badge: 'P',
                    brandColor: '#003087',
                    logoClass: 'paypal',
                    processingTitle: 'Redirecting to PayPal',
                    processingMessage: 'Please wait while we connect to PayPal.',
                    successHint: 'Paid via PayPal',
                    instructionTitle: 'PayPal confirmation',
                    instructionText: 'Log in to your PayPal account and review the payment.',
                };
            case 'card':
                return {
                    label: 'Credit / Debit Card',
                    desc: '',
                    badge: '💳',
                    brandColor: '#444444',
                    logoClass: 'card',
                    processingTitle: 'Authorizing card payment',
                    processingMessage: 'Please wait while we securely authorize your card.',
                    successHint: 'Paid via Card',
                    instructionTitle: '',
                    instructionText: '',
                };
            default:
                return {
                    label: code,
                    desc: '',
                    badge: '?',
                    brandColor: '#444444',
                    logoClass: 'card',
                    processingTitle: 'Processing payment',
                    processingMessage: 'Please wait while we process your payment.',
                    successHint: 'Payment completed',
                    instructionTitle: '',
                    instructionText: '',
                };
        }
    }

    function updateSelectedUI(button) {
        methodButtons.forEach(btn => btn.classList.remove('selected'));
        button.classList.add('selected');

        state.selectedMethod = button.dataset.methodCode || 'gcash';

        const fallback = methodMeta(state.selectedMethod);

        state.selectedLabel = button.dataset.methodLabel || fallback.label;
        state.selectedDesc = button.dataset.methodDesc || fallback.desc;
        state.selectedBadge = button.dataset.methodBadge || fallback.badge;
        state.selectedBrandColor = button.dataset.methodBrandColor || fallback.brandColor;
        state.selectedProcessingTitle = button.dataset.processingTitle || fallback.processingTitle;
        state.selectedProcessingMessage = button.dataset.processingMessage || fallback.processingMessage;
        state.selectedSuccessHint = button.dataset.successHint || fallback.successHint;

        detailMethodLogo.textContent = state.selectedBadge;
        detailMethodLogo.className = 'payment-logo ' + fallback.logoClass;
        detailMethodLogo.style.color = state.selectedBrandColor;

        detailMethodLabel.textContent = state.selectedLabel;
        detailMethodDesc.textContent = state.selectedDesc || 'Selected payment method';
        detailMethodHint.textContent = state.selectedSuccessHint || 'Selected payment method';
    }

    methodButtons.forEach(button => {
        button.addEventListener('click', () => updateSelectedUI(button));
        if (button.classList.contains('selected')) {
            updateSelectedUI(button);
        }
    });

    btnConfirmMethod?.addEventListener('click', () => {
        sectionMethod.classList.remove('active');
        sectionDetails.classList.add('active');
        window.scrollTo({ top: 0, behavior: 'smooth' });
    });

    btnChangeMethod?.addEventListener('click', () => {
        sectionDetails.classList.remove('active');
        sectionMethod.classList.add('active');
        window.scrollTo({ top: 0, behavior: 'smooth' });
    });

    btnPayLater?.addEventListener('click', () => {
        window.location.href = state.cancelUrl;
    });

    btnPayNow?.addEventListener('click', async () => {
    if (state.checkoutType === 'seller_membership') {
        if (state.selectedMethod === 'card') {
            cardOverlay.classList.add('show');
            return;
        }

        await redirectToSellerMembershipCheckout();
        return;
    }

    if (state.selectedMethod === 'card') {
        cardOverlay.classList.add('show');
        return;
    }

    showProcessing(state.selectedMethod);
    await delay(1800);
    await markPaymentPaid();
});

    closeCardOverlay?.addEventListener('click', () => {
        cardOverlay.classList.remove('show');
    });

    btnCardPayNow?.addEventListener('click', async () => {
    const cardName = document.getElementById('cardName').value.trim();
    const cardNumber = document.getElementById('cardNumber').value.trim();
    const cardExpiry = document.getElementById('cardExpiry').value.trim();
    const cardCvc = document.getElementById('cardCvc').value.trim();

    if (!cardName || !cardNumber || !cardExpiry || !cardCvc) {
        alert('Please complete the card details first.');
        return;
    }

    cardOverlay.classList.remove('show');

    if (state.checkoutType === 'seller_membership') {
        await redirectToSellerMembershipCheckout();
        return;
    }

    showProcessing('card');
    await delay(1800);
    await markPaymentPaid();
});

    btnGoToOrders?.addEventListener('click', () => {
        window.location.href = state.successRedirectUrl;
    });

    function showProcessing(methodCode) {
        const meta = methodMeta(methodCode);

        processingTitle.textContent = state.selectedProcessingTitle || meta.processingTitle;
        processingText.textContent = state.selectedProcessingMessage || meta.processingMessage;

        processingBadge.textContent = state.selectedBadge || meta.badge;
        processingBadge.style.color = state.selectedBrandColor || meta.brandColor;
        processingBadge.style.borderColor = hexToRgba(state.selectedBrandColor || meta.brandColor, 0.22);

        if (methodCode === 'gcash' || methodCode === 'maya' || methodCode === 'paypal') {
            walletInstructionBox.classList.remove('hidden');
            walletInstructionTitle.textContent = meta.instructionTitle;
            walletInstructionText.textContent = meta.instructionText;
        } else {
            walletInstructionBox.classList.add('hidden');
        }

        processingOverlay.classList.add('show');
    }

    function showSuccess() {
        successMethodText.textContent = state.selectedLabel;
        processingOverlay.classList.remove('show');
        successOverlay.classList.add('show');
    }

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
            processingOverlay.classList.remove('show');
            console.error('Non-JSON checkout response:', rawText);
            alert('Checkout request failed. Server did not return JSON.');
            return;
        }

        if (data && data.csrfHash) {
            state.csrfHash = data.csrfHash;
        }

        if (!response.ok || !data.success || !data.data?.checkout_url) {
            processingOverlay.classList.remove('show');
            alert(data.message || 'Unable to create checkout session.');
            return;
        }

        window.location.href = data.data.checkout_url;
    } catch (error) {
        processingOverlay.classList.remove('show');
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
})();
</script>