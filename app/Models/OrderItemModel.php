<?php

namespace App\Models;

use CodeIgniter\Model;

class OrderItemModel extends Model
{
    protected $table            = 'order_items';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'object';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['order_id', 'menu_id', 'menu_name', 'base_price', 'modifiers_total', 'total_price', 'quantity', 'item_status', 'notes'];

    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    protected $skipValidation = false;

    public function getWithOptions(int $orderId): array
    {
        $items = $this->where('order_id', $orderId)->findAll();
        if (empty($items)) return [];

        $optionModel = new OrderItemOptionModel();
        $allOptions = $optionModel->whereIn('order_item_id', array_column($items, 'id'))->findAll();

        $grouped = [];
        foreach ($allOptions as $opt) {
            $grouped[$opt->order_item_id][] = $opt;
        }

        foreach ($items as &$item) {
            $item->options = $grouped[$item->id] ?? [];
        }

        return $items;
    }
}