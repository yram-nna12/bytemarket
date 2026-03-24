<style>
:root {
    --bg: #f6f8fb;
    --card: #ffffff;
    --text: #1f2937;
    --muted: #6b7280;
    --line: #e5e7eb;
    --blue: #3b82f6;
    --green: #22c55e;
    --green-dark: #16a34a;
    --shadow: 0 10px 30px rgba(15, 23, 42, 0.08);
    --radius: 18px;
}

* {
    box-sizing: border-box;
}

body {
    margin: 0;
    background: var(--bg);
    color: var(--text);
    font-family: Arial, Helvetica, sans-serif;
}

.checkout-page {
    min-height: calc(100vh - 140px);
    padding: 32px 20px 48px;
}

.checkout-container {
    max-width: 1180px;
    margin: 0 auto;
}

.checkout-content {
    width: 100%;
}

.checkout-panel {
    background: transparent;
}

.checkout-main {
    width: 100%;
}

.checkout-view {
    display: none;
}

.checkout-view.is-active {
    display: block;
}

.hero-section {
    margin-bottom: 28px;
}

.hero-title {
    margin: 0;
    font-size: 64px;
    line-height: 1;
    font-weight: 800;
    letter-spacing: -0.03em;
}

.hero-title .accent {
    color: var(--green-dark);
}

.hero-title span:first-child {
    color: var(--blue);
}

.hero-subtitle,
.hero-helper {
    margin: 12px 0 0;
    color: var(--muted);
    font-size: 18px;
}

.details-section,
.methods-section {
    background: var(--card);
    border-radius: 24px;
    padding: 28px;
    box-shadow: var(--shadow);
    border: 1px solid #edf1f5;
}

.section-header h2 {
    margin: 0 0 8px;
    font-size: 22px;
}

.section-header p,
.section-header small {
    margin: 0;
    display: block;
    color: var(--muted);
}

.checkout-card {
    background: #fff;
    border: 1px solid var(--line);
    border-radius: var(--radius);
    padding: 20px;
    margin-top: 20px;
}

.line-label {
    margin-bottom: 16px;
    color: #4b5563;
    font-size: 15px;
    font-weight: 500;
}

.product-row {
    display: flex;
    align-items: center;
    gap: 16px;
}

.product-thumb {
    width: 88px;
    height: 88px;
    border-radius: 12px;
    border: 1px solid var(--line);
    background: #f3f4f6;
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
    flex-shrink: 0;
}

.product-thumb img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.product-thumb span {
    font-size: 13px;
    color: #9ca3af;
    font-weight: 600;
}

.product-meta {
    flex: 1;
}

.product-title {
    font-size: 20px;
    font-weight: 700;
    margin-bottom: 8px;
}

.product-price {
    color: #4b5563;
    font-size: 16px;
}

.product-qty {
    font-size: 24px;
    font-weight: 500;
    color: #374151;
}

.payment-summary-card {
    margin-top: 24px;
}

.method-summary {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 20px;
}

.method-left {
    display: flex;
    align-items: center;
    gap: 14px;
}

.method-badge {
    width: 42px;
    height: 42px;
    border-radius: 999px;
    border: 1px solid #d1d5db;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 700;
    background: #fff;
}

.method-title {
    font-size: 18px;
    font-weight: 700;
}

.method-desc,
.method-hint {
    margin-top: 4px;
    color: var(--muted);
    font-size: 15px;
}

.change-method-btn {
    border: none;
    background: var(--blue);
    color: #fff;
    padding: 12px 18px;
    border-radius: 12px;
    font-size: 15px;
    font-weight: 700;
    cursor: pointer;
}

.checkout-total-bar {
    margin-top: 24px;
    background: #f9fafb;
    border: 1px solid var(--line);
    border-radius: 18px;
    padding: 22px 24px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 20px;
}

.total-label {
    color: var(--muted);
    font-size: 16px;
    margin-bottom: 8px;
}

.total-amount {
    font-size: 44px;
    font-weight: 800;
    color: #111827;
}

.checkout-actions,
.overlay-actions,
.method-confirm-wrap {
    display: flex;
    align-items: center;
    gap: 12px;
}

.method-confirm-wrap {
    justify-content: center;
    margin-top: 28px;
}

.btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-width: 140px;
    height: 48px;
    border-radius: 12px;
    font-size: 15px;
    font-weight: 800;
    text-decoration: none;
    border: none;
    cursor: pointer;
}

.btn-primary {
    background: var(--green-dark);
    color: #fff;
}

.btn-secondary {
    background: var(--blue);
    color: #fff;
}

.method-group + .method-group {
    margin-top: 24px;
}

.method-group-title {
    margin-bottom: 16px;
    font-size: 18px;
    color: #4b5563;
}

.method-option {
    border: 1px solid #d6dee8;
    border-radius: 999px;
    padding: 14px 18px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 18px;
    cursor: pointer;
    background: #fff;
}

.method-option + .method-option {
    margin-top: 14px;
}

.method-option.is-selected {
    border-color: #86efac;
    box-shadow: inset 0 0 0 1px #86efac;
}

.method-option-left {
    display: flex;
    align-items: center;
    gap: 16px;
}

.method-option-title {
    font-size: 18px;
    font-weight: 700;
}

.method-option-desc {
    margin-top: 4px;
    color: var(--muted);
}

.method-radio {
    width: 24px;
    height: 24px;
    border-radius: 999px;
    border: 2px solid #94a3b8;
    display: inline-block;
    position: relative;
}

.method-radio.is-selected {
    border-color: var(--green-dark);
}

.method-radio.is-selected::after {
    content: "";
    width: 10px;
    height: 10px;
    border-radius: 999px;
    background: var(--green-dark);
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
}

.overlay {
    position: fixed;
    inset: 0;
    background: rgba(15, 23, 42, 0.45);
    display: none;
    align-items: center;
    justify-content: center;
    z-index: 9999;
    padding: 20px;
}

.overlay.show {
    display: flex;
}

.overlay-card {
    width: 100%;
    max-width: 460px;
    background: #fff;
    border-radius: 18px;
    padding: 28px;
    box-shadow: var(--shadow);
    text-align: center;
}

.overlay-card h3 {
    margin: 0 0 12px;
    font-size: 24px;
}

.overlay-card p {
    margin: 0;
    color: var(--muted);
    line-height: 1.6;
}

.card-form-card {
    text-align: left;
}

.card-form-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 12px;
    margin: 22px 0;
}

.card-form-grid input {
    width: 100%;
    border: 1px solid #d1d5db;
    border-radius: 12px;
    padding: 14px;
    font-size: 14px;
}

.card-form-grid input:first-child,
.card-form-grid input:nth-child(2) {
    grid-column: span 2;
}

@media (max-width: 768px) {
    .hero-title {
        font-size: 42px;
    }

    .details-section,
    .methods-section {
        padding: 20px;
    }

    .product-row,
    .method-summary,
    .checkout-total-bar {
        flex-direction: column;
        align-items: flex-start;
    }

    .checkout-actions {
        width: 100%;
        flex-direction: column;
    }

    .checkout-actions .btn {
        width: 100%;
    }

    .card-form-grid {
        grid-template-columns: 1fr;
    }

    .card-form-grid input:first-child,
    .card-form-grid input:nth-child(2) {
        grid-column: span 1;
    }
}
</style>