<?php

namespace App\Helpers;

/**
 * Shared order-status classification used by Orders, Wallet, and Analytics.
 */
final class OrderStatusHelper
{
    /** Statuses that represent a completed/paid order or item. */
    private const COMPLETED_STATUSES = ['completed', 'delivered', 'paid', 'pail', 'success', 'succeeded'];

    /** Statuses that represent a pending/processing order or item. */
    private const PENDING_STATUSES = ['pending', 'unpaid', 'processing', 'confirmed', 'shipped'];

    /** Statuses that represent a refunded/cancelled order or item. */
    private const REFUND_STATUSES = ['refunded', 'refund', 'returned', 'cancelled'];

    public static function isCompleted(string $status): bool
    {
        return in_array($status, self::COMPLETED_STATUSES, true);
    }

    public static function isPending(string $status): bool
    {
        return in_array($status, self::PENDING_STATUSES, true);
    }

    public static function isRefunded(string $status): bool
    {
        return in_array($status, self::REFUND_STATUSES, true);
    }

    /**
     * Classify a set of related statuses (item, order, payment) into a single bucket.
     *
     * @param string ...$statuses  Already lower-cased, trimmed status strings.
     * @return string  One of 'refunded', 'completed', or 'pending'.
     */
    public static function resolveBucket(string ...$statuses): string
    {
        foreach ($statuses as $s) {
            if (self::isRefunded($s)) {
                return 'refunded';
            }
        }

        foreach ($statuses as $s) {
            if (self::isCompleted($s)) {
                return 'completed';
            }
        }

        return 'pending';
    }

    /**
     * Normalize a raw status string to one of: completed, processing, cancelled, pending.
     */
    public static function normalize(string $rawStatus): string
    {
        $status = strtolower(trim($rawStatus));

        if (self::isCompleted($status)) {
            return 'completed';
        }

        if (in_array($status, ['processing', 'confirmed', 'shipped'], true)) {
            return 'processing';
        }

        if (self::isRefunded($status)) {
            return 'cancelled';
        }

        return 'pending';
    }
}
