<?php

namespace App\Libraries;

use App\Models\AuthModel;
use App\Models\SubscriptionModel;

class UserSettingsData
{
    public function getByUserId(int $userId): array
    {
        $authModel = new AuthModel();
        $subscriptionModel = new SubscriptionModel();

        $user = $authModel->getUserById($userId);
        $subscription = null;

        try {
            $subscription = $subscriptionModel->where('user_id', $userId)->first();
        } catch (\Throwable $e) {
            $subscription = null;
        }

        $role = strtolower(trim((string) (
            $user['account_type']
            ?? $user['role']
            ?? session()->get('account_type')
            ?? session()->get('role')
            ?? 'buyer'
        )));

        $userSubscriptionStatus = strtolower(trim((string) ($user['subscription_status'] ?? '')));
        $subscriptionTableStatus = strtolower(trim((string) ($subscription['status'] ?? '')));
        $subscriptionEndDate = $subscription['end_date']
            ?? $user['subscription_end_date']
            ?? null;

        $isSubscriptionExpired = false;
        if (!empty($subscriptionEndDate)) {
            try {
                $isSubscriptionExpired = strtotime((string) $subscriptionEndDate) < time();
            } catch (\Throwable $e) {
                $isSubscriptionExpired = false;
            }
        }

        $membershipStatus = 'none';
        if ($role === 'seller') {
            if (($subscriptionTableStatus === 'active' || $userSubscriptionStatus === 'active') && !$isSubscriptionExpired) {
                $membershipStatus = 'active';
            } elseif ($subscriptionTableStatus === 'inactive' || $userSubscriptionStatus === 'inactive') {
                $membershipStatus = 'inactive';
            } elseif ($isSubscriptionExpired) {
                $membershipStatus = 'expired';
            } else {
                $membershipStatus = 'inactive';
            }
        }

        $membershipLabel = trim((string) (
            $user['membership_label']
            ?? match ($membershipStatus) {
                'active' => 'Active',
                'expired' => 'Expired',
                'inactive' => 'Inactive',
                default => 'None',
            }
        ));

        $paymentMethod = strtolower(trim((string) ($subscription['payment_method'] ?? 'gcash')));
        if (!in_array($paymentMethod, ['gcash', 'maya'], true)) {
            $paymentMethod = 'gcash';
        }

        $cashoutMethod = strtolower(trim((string) ($subscription['cashout_method'] ?? 'gcash')));
        if (!in_array($cashoutMethod, ['gcash', 'maya'], true)) {
            $cashoutMethod = 'gcash';
        }

        $membershipStartedAt = $subscription['subscription_date'] ?? null;
        $membershipStartedAtDisplay = '';
        if (!empty($membershipStartedAt)) {
            try {
                $membershipStartedAtDisplay = date('m/d/Y', strtotime((string) $membershipStartedAt));
            } catch (\Throwable $e) {
                $membershipStartedAtDisplay = '';
            }
        }

        $membershipEndDateDisplay = '';
        if (!empty($subscriptionEndDate)) {
            try {
                $membershipEndDateDisplay = date('m/d/Y', strtotime((string) $subscriptionEndDate));
            } catch (\Throwable $e) {
                $membershipEndDateDisplay = '';
            }
        }

        return [
            'user' => $user,
            'subscription' => $subscription,

            'userRole' => $role,
            'membershipStatus' => $membershipStatus,
            'membershipLabel' => $membershipLabel,

            'emailAddress' => (string) ($user['email'] ?? ''),
            'fullName' => (string) ($user['full_name'] ?? ''),

            'paymentMethod' => $paymentMethod,
            'cashoutMethod' => $cashoutMethod,

            'paymentMethods' => [
                [
                    'code' => 'gcash',
                    'label' => 'Gcash',
                    'is_default' => $paymentMethod === 'gcash',
                ],
                [
                    'code' => 'maya',
                    'label' => 'maya',
                    'is_default' => $paymentMethod === 'maya',
                ],
            ],

            'cashOutMethods' => $role === 'seller' ? [
                [
                    'code' => 'gcash',
                    'label' => 'Gcash',
                    'is_default' => $cashoutMethod === 'gcash',
                ],
                [
                    'code' => 'maya',
                    'label' => 'maya',
                    'is_default' => $cashoutMethod === 'maya',
                ],
            ] : [],

            'membershipCard' => [
                'title' => 'ByteMarket Seller Membership',
                'price' => '₱ 99.00',
                'period' => '/month',
                'started_at' => $membershipStartedAtDisplay !== '' ? $membershipStartedAtDisplay : '—',
                'valid_until' => $membershipEndDateDisplay !== '' ? $membershipEndDateDisplay : '—',
                'features' => [
                    'Unlimited product uploads',
                    'Sell and manage digital assets',
                    'Priority product listing',
                    'Access to seller dashboard tools',
                ],
            ],

            'session' => [
                'email' => $user['email'] ?? session()->get('email'),
                'role' => $role,
                'account_type' => $role,
                'subscription_status' => $membershipStatus === 'active' ? 'active' : 'inactive',
                'membership_label' => $membershipLabel,
                'subscription_end_date' => $subscriptionEndDate,
                'payment_method' => $paymentMethod,
                'cashout_method' => $cashoutMethod,
                'can_access_seller_dashboard' => $role === 'seller' && $membershipStatus === 'active',
            ],
        ];
    }
}