<?php

namespace App\Helpers;

/**
 * Shared authentication / authorisation guard helpers.
 *
 * Replaces identical ensureSellerAccess(), currentSellerId(), and login-check
 * boilerplate duplicated across Products, Bytefolio, Analytics, Wallet, Orders,
 * Subscription, Settings, and Notifications controllers.
 */
final class AuthHelper
{
    /**
     * Return the current logged-in user ID, or 0 when not logged in.
     */
    public static function currentUserId(): int
    {
        return (int) (session()->get('userId') ?? session()->get('user_id') ?? 0);
    }

    /**
     * Return true when the current session belongs to a logged-in user.
     */
    public static function isLoggedIn(): bool
    {
        return (bool) session()->get('isLoggedIn');
    }

    /**
     * Guard that requires a logged-in session.
     *
     * @return \CodeIgniter\HTTP\RedirectResponse|null  A redirect when not logged in; null when OK.
     */
    public static function ensureLoggedIn(): ?\CodeIgniter\HTTP\RedirectResponse
    {
        if (!self::isLoggedIn()) {
            return redirect()->to('/auth/login');
        }

        return null;
    }

    /**
     * Guard that requires a logged-in seller account.
     *
     * When $forApi is true the guard returns JSON error responses instead of
     * redirects — matching the pattern used in Analytics.
     *
     * @return \CodeIgniter\HTTP\RedirectResponse|\CodeIgniter\HTTP\ResponseInterface|null
     */
    public static function ensureSellerAccess(bool $forApi = false)
    {
        if (!self::isLoggedIn()) {
            if ($forApi) {
                return service('response')->setJSON(['error' => 'Unauthorized'])->setStatusCode(401);
            }

            return redirect()->to('/auth/login');
        }

        $role = strtolower(trim((string) (session()->get('role') ?? 'buyer')));
        $accountType = strtolower(trim((string) (session()->get('account_type') ?? 'buyer')));
        if ($role !== 'seller' && $accountType !== 'seller') {
            if ($forApi) {
                return service('response')->setJSON(['error' => 'Seller access required'])->setStatusCode(403);
            }

            return redirect()->to('/home')->with('error', 'Access denied. Seller account required.');
        }

        return null;
    }
}
