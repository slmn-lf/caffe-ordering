<?php

namespace App\Models;

use CodeIgniter\Model;

class UserPermissionModel extends Model
{
    protected $table            = 'user_permissions';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'object';
    protected $useTimestamps    = false;
    protected $allowedFields    = ['user_id', 'permission_id', 'level'];

    public function getUserPermissions(int $userId): array
    {
        return $this->select('permissions.slug, user_permissions.level, user_permissions.permission_id')
            ->join('permissions', 'permissions.id = user_permissions.permission_id')
            ->where('user_permissions.user_id', $userId)
            ->findAll();
    }

    public function hasPermission(int $userId, string $permissionSlug, string $level = 'read'): bool
    {
        $result = $this->select('user_permissions.level')
            ->join('permissions', 'permissions.id = user_permissions.permission_id')
            ->where('user_permissions.user_id', $userId)
            ->where('permissions.slug', $permissionSlug)
            ->first();

        if (!$result) return false;

        $levels = ['read' => 0, 'write' => 1];
        return ($levels[$result->level] ?? -1) >= ($levels[$level] ?? 0);
    }
}
