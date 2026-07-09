<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\UserPermissionModel;
use App\Models\PermissionModel;
use App\Models\UserModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class Permissions extends BaseController
{
    public function edit(int $userId)
    {
        $userModel = new UserModel();
        $user = $userModel->find($userId);

        if (! $user) {
            throw new PageNotFoundException('User tidak ditemukan');
        }

        $permModel = new PermissionModel();
        $upModel   = new UserPermissionModel();

        $permissions = $permModel->findAll();
        $userPerms   = $upModel->getUserPermissions($userId);
        $userPermMap = [];
        foreach ($userPerms as $up) {
            $userPermMap[$up->permission_id] = $up->level;
        }

        return view('Admin/Users/permissions', [
            'pageTitle'   => 'Izin Khusus - ' . $user->name,
            'user'        => $user,
            'permissions' => $permissions,
            'userPermMap' => $userPermMap,
        ]);
    }

    public function update(int $userId)
    {
        $userModel = new UserModel();
        $user = $userModel->find($userId);

        if (! $user) {
            throw new PageNotFoundException('User tidak ditemukan');
        }

        $levels = $this->request->getPost('permissions') ?? [];

        $permModel = new PermissionModel();
        $upModel   = new UserPermissionModel();

        $allPermissions = $permModel->findAll();

        $upModel->where('user_id', $userId)->delete();

        foreach ($allPermissions as $perm) {
            $level = $levels[$perm->id] ?? '';

            if (! in_array($level, ['read', 'write'], true)) {
                continue;
            }

            $upModel->insert([
                'user_id'       => $userId,
                'permission_id' => $perm->id,
                'level'         => $level,
            ]);
        }

        return redirect()->to('/admin/users')->with('success', 'Izin untuk ' . $user->name . ' berhasil diperbarui');
    }
}
