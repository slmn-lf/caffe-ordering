<?php

namespace App\Models;

use CodeIgniter\Model;

class CafeTableModel extends Model
{
    protected $table            = 'tables';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'object';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['area_id', 'table_name', 'token', 'is_active'];

    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    protected $skipValidation = false;

    protected $beforeInsert = ['generateToken'];

    protected function generateToken(array $data): array
    {
        $data['data']['token'] = bin2hex(random_bytes(32));
        return $data;
    }
}
