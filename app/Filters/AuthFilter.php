<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class AuthFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $session = \Config\Services::session();

        if (!$session->get('isLoggedIn')) {
            $session->set('redirect_url', current_url());
            return redirect()->to('/auth/login')->with('error', 'Please login to continue');
        }

        if ($arguments) {
            $userRole = strtolower(trim((string) ($session->get('role') ?? '')));
            $allowedRoles = array_map(static fn($role) => strtolower(trim((string) $role)), $arguments);

            if (!in_array($userRole, $allowedRoles, true)) {
                return redirect()->to('/home')->with('error', 'Access denied');
            }
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
    }
}