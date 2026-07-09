<?php

namespace App\Models;

use CodeIgniter\Model;

class MenuOptionAssignmentModel extends Model
{
    protected $table            = 'menu_option_assignments';
    protected $primaryKey       = null;
    protected $returnType       = 'object';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['menu_id', 'group_id'];

    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = '';

    public function getGroupIdsForMenu(int $menuId): array
    {
        $rows = $this->select('group_id')
            ->where('menu_id', $menuId)
            ->findAll();

        return array_map(fn($r) => (int) $r->group_id, $rows);
    }

    public function setForMenu(int $menuId, array $groupIds): void
    {
        $this->where('menu_id', $menuId)->delete();

        $data = [];
        foreach ($groupIds as $gid) {
            $data[] = [
                'menu_id' => $menuId,
                'group_id' => (int) $gid,
            ];
        }

        if (! empty($data)) {
            $this->insertBatch($data);
        }
    }
}
