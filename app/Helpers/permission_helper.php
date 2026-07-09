<?php

use App\Models\UserPermissionModel;

if (!function_exists('has_permission')) {
    function has_permission(string $permissionSlug, string $level = 'read'): bool
    {
        $userId = session()->get('id');
        $role   = session()->get('role');

        if (!$userId) return false;

        if ($role === 'admin') return true;

        $model = new UserPermissionModel();
        return $model->hasPermission($userId, $permissionSlug, $level);
    }
}
