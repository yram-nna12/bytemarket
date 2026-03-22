<?php

namespace App\Controllers;

use Config\Database;

class Admin extends BaseController
{
    private function guardAdmin()
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/auth/login');
        }

        if (strtolower((string) session()->get('role')) !== 'admin') {
            return redirect()->to('/home')->with('error', 'Access denied.');
        }

        return null;
    }

    public function dashboard()
    {
        if ($redirect = $this->guardAdmin()) {
            return $redirect;
        }

        $db = Database::connect();

        // 1) Total buyers
        $buyerCount = $db->table('users')
            ->where('role', 'buyer')
            ->countAllResults();

        // 2) Total sellers
        $sellerCount = $db->table('users')
            ->where('role', 'seller')
            ->countAllResults();

        // 3) Total orders
        $orderCount = $db->table('orders')
            ->countAllResults();

        // 4) Product count per category
        $categoryCounts = [];
        if ($db->tableExists('products') && $db->tableExists('categories')) {
            $categoryCounts = $db->table('products')
                ->select('categories.name AS category_name, COUNT(products.id) AS total_products')
                ->join('categories', 'categories.id = products.category_id', 'left')
                ->groupBy('products.category_id')
                ->orderBy('total_products', 'DESC')
                ->get()
                ->getResultArray();
        }

        // 5) Seller membership status list
        $sellerMemberships = $db->table('users')
            ->select('id, full_name, email, city, country, membership_label, subscription_status, subscription_end_date, created_at')
            ->where('role', 'seller')
            ->orderBy('created_at', 'DESC')
            ->get()
            ->getResultArray();

        // Split seller membership groups
        $activeSellers = [];
        $expiredSellers = [];
        $inactiveSellers = [];

        $today = date('Y-m-d');

        foreach ($sellerMemberships as $seller) {
            $status = strtolower((string) ($seller['subscription_status'] ?? 'inactive'));
            $endDate = $seller['subscription_end_date'] ?? null;

            if ($status === 'active') {
                if (!empty($endDate) && $endDate < $today) {
                    $expiredSellers[] = $seller;
                } else {
                    $activeSellers[] = $seller;
                }
            } else {
                $inactiveSellers[] = $seller;
            }
        }

        return view('admin/dashboard', [
            'buyerCount'       => $buyerCount,
            'sellerCount'      => $sellerCount,
            'orderCount'       => $orderCount,
            'categoryCounts'   => $categoryCounts,
            'activeSellers'    => $activeSellers,
            'expiredSellers'   => $expiredSellers,
            'inactiveSellers'  => $inactiveSellers,
        ]);
    }
}