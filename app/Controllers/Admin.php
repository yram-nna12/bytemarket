<?php

namespace App\Controllers;

use Config\Database;
use App\Models\CategoryModel;
use App\Models\SubcategoryModel;

class Admin extends BaseController
{
    private function guardAdmin()
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/auth/login');
        }

        if (strtolower(trim((string) session()->get('role'))) !== 'admin') {
            return redirect()->to('/home')->with('error', 'Access denied.');
        }

        return null;
    }

    private function groupSellerMemberships(array $sellers): array
    {
        $activeSellers = [];
        $expiredSellers = [];
        $inactiveSellers = [];

        $today = date('Y-m-d');

        foreach ($sellers as $seller) {
            $status = strtolower((string) ($seller['subscription_status'] ?? 'inactive'));
            $endDate = $seller['subscription_end_date'] ?? null;

            if ($status === 'expired') {
                $expiredSellers[] = $seller;
            } elseif ($status === 'active') {
                if (!empty($endDate) && $endDate < $today) {
                    $expiredSellers[] = $seller;
                } else {
                    $activeSellers[] = $seller;
                }
            } else {
                $inactiveSellers[] = $seller;
            }
        }

        return [
            'activeSellers' => $activeSellers,
            'expiredSellers' => $expiredSellers,
            'inactiveSellers' => $inactiveSellers,
        ];
    }

    public function dashboard()
    {
        if ($redirect = $this->guardAdmin()) {
            return $redirect;
        }

        $db = Database::connect();

        $buyerCount = $db->table('users')
            ->where('LOWER(role)', 'buyer')
            ->countAllResults();

        $sellerCount = $db->table('users')
            ->where('LOWER(role)', 'seller')
            ->countAllResults();

        $orderCount = $db->table('orders')->countAllResults();

        $categoryCounts = $db->table('products p')
            ->select('COALESCE(c.name, p.category, "Uncategorized") AS category_name, COUNT(p.id) AS total_products')
            ->join('categories c', 'c.id = p.category_id', 'left')
            ->groupBy('COALESCE(c.name, p.category, "Uncategorized")')
            ->orderBy('total_products', 'DESC')
            ->get()
            ->getResultArray();

        $sellerRows = $db->table('users')
            ->select('id, full_name, email, city, country, membership_label, subscription_status, subscription_end_date, created_at')
            ->where('LOWER(role)', 'seller')
            ->orderBy('created_at', 'DESC')
            ->get()
            ->getResultArray();

        $grouped = $this->groupSellerMemberships($sellerRows);

        return view('admin/dashboard', [
            'buyerCount' => $buyerCount,
            'sellerCount' => $sellerCount,
            'orderCount' => $orderCount,
            'categoryCounts' => $categoryCounts,
            'activeSellers' => $grouped['activeSellers'],
            'expiredSellers' => $grouped['expiredSellers'],
            'inactiveSellers' => $grouped['inactiveSellers'],
        ]);
    }

    public function sellerAccounts()
    {
        if ($redirect = $this->guardAdmin()) {
            return $redirect;
        }

        $db = Database::connect();

        $sellerRows = $db->table('users')
            ->select('id, full_name, email, city, country, membership_label, subscription_status, subscription_end_date, created_at')
            ->where('LOWER(role)', 'seller')
            ->orderBy('created_at', 'DESC')
            ->get()
            ->getResultArray();

        $grouped = $this->groupSellerMemberships($sellerRows);

        return view('admin/seller_accounts', [
            'activeSellers' => $grouped['activeSellers'],
            'expiredSellers' => $grouped['expiredSellers'],
            'inactiveSellers' => $grouped['inactiveSellers'],
        ]);
    }

    public function editSeller($id = null)
    {
        if ($redirect = $this->guardAdmin()) {
            return $redirect;
        }

        $db = Database::connect();

        $seller = $db->table('users')
            ->select('id, full_name, email, city, country, membership_label, subscription_status, subscription_end_date, created_at')
            ->where('id', $id)
            ->where('LOWER(role)', 'seller')
            ->get()
            ->getRowArray();

        if (!$seller) {
            return redirect()->to('/admin/seller-accounts')->with('error', 'Seller not found.');
        }

        return view('admin/edit_seller', ['seller' => $seller]);
    }

    public function updateSeller($id = null)
    {
        if ($redirect = $this->guardAdmin()) {
            return $redirect;
        }

        $db = Database::connect();

        $seller = $db->table('users')
            ->where('id', $id)
            ->where('LOWER(role)', 'seller')
            ->get()
            ->getRowArray();

        if (!$seller) {
            return redirect()->to('/admin/seller-accounts')->with('error', 'Seller not found.');
        }

        $membershipLabel = trim((string) $this->request->getPost('membership_label'));
        $subscriptionStatus = strtolower(trim((string) $this->request->getPost('subscription_status')));
        $subscriptionEndDate = trim((string) $this->request->getPost('subscription_end_date'));

        if ($membershipLabel === '') {
            $membershipLabel = 'Active';
        }

        if (!in_array($subscriptionStatus, ['active', 'inactive', 'expired'], true)) {
            return redirect()->back()->withInput()->with('error', 'Invalid subscription status.');
        }

        $updated = $db->table('users')
            ->where('id', $id)
            ->update([
                'membership_label' => $membershipLabel,
                'subscription_status' => $subscriptionStatus,
                'subscription_end_date' => $subscriptionEndDate !== '' ? $subscriptionEndDate : null,
                'updated_at' => date('Y-m-d H:i:s'),
            ]);

        if (!$updated) {
            log_message('error', 'Failed to update seller membership for user ID: ' . $id);
            return redirect()->back()->withInput()->with('error', 'Failed to update seller membership. Please try again.');
        }

        return redirect()->to('/admin/seller-accounts')->with('success', 'Seller membership updated successfully.');
    }

    public function buyerAccounts()
    {
        if ($redirect = $this->guardAdmin()) {
            return $redirect;
        }

        $db = Database::connect();

        $buyers = $db->table('users')
            ->select('id, full_name, email, city, country, created_at, role')
            ->where('LOWER(role)', 'buyer')
            ->orderBy('created_at', 'DESC')
            ->get()
            ->getResultArray();

        return view('admin/buyer_accounts', ['buyers' => $buyers]);
    }

    public function editBuyer($id = null)
    {
        if ($redirect = $this->guardAdmin()) {
            return $redirect;
        }

        $db = Database::connect();

        $buyer = $db->table('users')
            ->select('id, full_name, email, city, country, created_at, role')
            ->where('id', $id)
            ->where('LOWER(role)', 'buyer')
            ->get()
            ->getRowArray();

        if (!$buyer) {
            return redirect()->to('/admin/buyer-accounts')->with('error', 'Buyer not found.');
        }

        return view('admin/edit_buyer', ['buyer' => $buyer]);
    }

    public function updateBuyer($id = null)
    {
        if ($redirect = $this->guardAdmin()) {
            return $redirect;
        }

        $db = Database::connect();

        $buyer = $db->table('users')
            ->where('id', $id)
            ->where('LOWER(role)', 'buyer')
            ->get()
            ->getRowArray();

        if (!$buyer) {
            return redirect()->to('/admin/buyer-accounts')->with('error', 'Buyer not found.');
        }

        $fullName = trim((string) $this->request->getPost('full_name'));
        $email = trim((string) $this->request->getPost('email'));
        $password = trim((string) $this->request->getPost('password'));

        $updateData = [
            'full_name' => $fullName,
            'email' => $email,
            'updated_at' => date('Y-m-d H:i:s'),
        ];

        if ($password !== '') {
            $updateData['password'] = password_hash($password, PASSWORD_DEFAULT);
        }

        $updated = $db->table('users')
            ->where('id', $id)
            ->update($updateData);

        if (!$updated) {
            log_message('error', 'Failed to update buyer account for user ID: ' . $id);
            return redirect()->back()->withInput()->with('error', 'Failed to update buyer account. Please try again.');
        }

        return redirect()->to('/admin/buyer-accounts')->with('success', 'Buyer account updated successfully.');
    }

    public function products()
    {
        if ($redirect = $this->guardAdmin()) {
            return $redirect;
        }

        $categoryModel = new CategoryModel();
        $subcategoryModel = new SubcategoryModel();

        $categories = $categoryModel->orderBy('name', 'ASC')->findAll();

        $subcategories = $subcategoryModel
            ->select('subcategories.*, categories.name AS category_name')
            ->join('categories', 'categories.id = subcategories.category_id', 'left')
            ->orderBy('categories.name', 'ASC')
            ->orderBy('subcategories.name', 'ASC')
            ->findAll();

        return view('admin/products', [
            'categories' => $categories,
            'subcategories' => $subcategories,
        ]);
    }

    public function saveCategory()
    {
        if ($redirect = $this->guardAdmin()) {
            return $redirect;
        }

        $name = trim((string) $this->request->getPost('category_name'));

        if ($name === '') {
            return redirect()->to('/admin/products')->with('error', 'Category name is required.');
        }

        $categoryModel = new CategoryModel();
        $existing = $categoryModel->where('name', $name)->first();

        if (!$existing) {
            $result = $categoryModel->insert([
                'name' => $name,
                'slug' => url_title($name, '-', true),
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ]);

            if ($result === false) {
                log_message('error', 'Failed to insert category: ' . $name);
                return redirect()->to('/admin/products')->with('error', 'Failed to save category. Please try again.');
            }
        }

        return redirect()->to('/admin/products')->with('success', 'Category saved successfully.');
    }

    public function saveSubcategory()
    {
        if ($redirect = $this->guardAdmin()) {
            return $redirect;
        }

        $name = trim((string) $this->request->getPost('subcategory_name'));
        $categoryId = (int) $this->request->getPost('category_id');

        if ($name === '' || $categoryId <= 0) {
            return redirect()->to('/admin/products')->with('error', 'Subcategory name and category are required.');
        }

        $subcategoryModel = new SubcategoryModel();

        $existing = $subcategoryModel
            ->where('name', $name)
            ->where('category_id', $categoryId)
            ->first();

        if (!$existing) {
            $result = $subcategoryModel->insert([
                'category_id' => $categoryId,
                'name' => $name,
                'slug' => url_title($name, '-', true),
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ]);

            if ($result === false) {
                log_message('error', 'Failed to insert subcategory: ' . $name . ' (category_id: ' . $categoryId . ')');
                return redirect()->to('/admin/products')->with('error', 'Failed to save subcategory. Please try again.');
            }
        }

        return redirect()->to('/admin/products')->with('success', 'Subcategory saved successfully.');
    }

    public function deleteSubcategory($id = null)
    {
        if ($redirect = $this->guardAdmin()) {
            return $redirect;
        }

        if (!$id) {
            return redirect()->to('/admin/products')->with('error', 'Invalid subcategory.');
        }

        $subcategoryModel = new SubcategoryModel();
        $deleted = $subcategoryModel->delete($id);

        if (!$deleted) {
            log_message('error', 'Failed to delete subcategory ID: ' . $id);
            return redirect()->to('/admin/products')->with('error', 'Failed to delete subcategory. Please try again.');
        }

        return redirect()->to('/admin/products')->with('success', 'Subcategory deleted successfully.');
    }

    public function orders()
    {
        if ($redirect = $this->guardAdmin()) {
            return $redirect;
        }

        $db = Database::connect();

        $orders = $db->table('order_items oi')
            ->select('
                oi.order_item_id,
                o.order_number,
                oi.product_title,
                buyer.full_name AS buyer_name,
                seller.full_name AS seller_name,
                oi.unit_price,
                oi.item_status,
                oi.created_at
            ')
            ->join('orders o', 'o.order_id = oi.order_id', 'left')
            ->join('users buyer', 'buyer.id = o.user_id', 'left')
            ->join('users seller', 'seller.id = oi.seller_id', 'left')
            ->orderBy('oi.created_at', 'DESC')
            ->get()
            ->getResultArray();

        return view('admin/orders', ['orders' => $orders]);
    }
}