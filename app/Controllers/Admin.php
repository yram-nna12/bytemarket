<?php

namespace App\Controllers;

class Admin extends BaseController
{
    public function dashboard()
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/auth/login');
        }

        if (strtolower((string) session()->get('role')) !== 'admin') {
            return redirect()->to('/home')->with('error', 'Access denied.');
        }

        return view('admin/dashboard');
    }
}
