<?php

namespace App\Models;

use CodeIgniter\Model;

class MenuOptionValueModel extends Model
{
    protected $table            = 'menu_option_values';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'object';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['group_id', 'label', 'price_modifier', 'is_default', 'sort_order', 'is_active'];

    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    protected $validationRules = [
        'group_id'       => 'required|is_not_unique[menu_option_groups.id]',
        'label'          => 'required|min_length[1]|max_length[200]',
        'price_modifier' => 'permit_empty|integer',
        'is_default'     => 'permit_empty|in_list[0,1]',
        'sort_order'     => 'permit_empty|integer',
        'is_active'      => 'permit_empty|in_list[0,1]',
    ];
}
