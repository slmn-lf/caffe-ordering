<?php

namespace App\Models;

use CodeIgniter\Model;

class MenuOptionGroupModel extends Model
{
    protected $table            = 'menu_option_groups';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'object';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['name', 'type', 'is_required', 'sort_order', 'is_active'];

    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    protected $validationRules = [
        'name'        => 'required|min_length[2]|max_length[100]',
        'type'        => 'required|in_list[select,checkbox]',
        'is_required' => 'permit_empty|in_list[0,1]',
        'sort_order'  => 'permit_empty|integer',
        'is_active'   => 'permit_empty|in_list[0,1]',
    ];

    public function getWithValues(int $id): ?object
    {
        $group = $this->find($id);
        if (! $group) return null;

        $valueModel = new MenuOptionValueModel();
        $group->values = $valueModel->where('group_id', $id)
            ->orderBy('sort_order', 'ASC')
            ->findAll();

        return $group;
    }

    public function getAllWithValues(bool $activeOnly = false): array
    {
        if ($activeOnly) {
            $this->where('is_active', 1);
        }

        $groups = $this->orderBy('sort_order', 'ASC')->findAll();
        $valueModel = new MenuOptionValueModel();

        foreach ($groups as &$group) {
            $query = $valueModel->where('group_id', $group->id);
            if ($activeOnly) {
                $query->where('is_active', 1);
            }
            $group->values = $query->orderBy('sort_order', 'ASC')->findAll();
        }

        return $groups;
    }
}
