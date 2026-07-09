<?php

namespace App\Controllers;

class Dashboard extends BaseController
{
    public function index()
    {
        $allowedRoles = ['admin', 'barista', 'kasir', 'kitchen'];
        $role = strtolower((string) session()->get('role'));

        if (!in_array($role, $allowedRoles, true)) {
            $role = 'guest';
        }

        return view('dashboard/index', [
            'pageTitle' => $role === 'guest' ? 'Dashboard' : 'Dashboard ' . ucfirst($role),
            'name'      => (string) session()->get('name'),
            'role'      => $role,
        ]);
    }
}
