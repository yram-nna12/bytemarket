<?php

namespace App\Controllers;

use App\Libraries\UserSettingsData;

class Settings extends BaseController
{
    public function index(): string|\CodeIgniter\HTTP\RedirectResponse
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/auth/login');
        }

        $userId = (int) (session()->get('userId') ?? 0);
        if ($userId <= 0) {
            return redirect()->to('/auth/login');
        }

        $settingsData = new UserSettingsData();
        $data = $settingsData->getByUserId($userId);

        if (!empty($data['session']) && is_array($data['session'])) {
            session()->set($data['session']);
        }

        return view('settings/shared_settings', $data);
    }
}