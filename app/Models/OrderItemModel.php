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

    public function getKitchenItems(): array
    {
        $this->select('order_items.*, pager_number, customer_name, orders.token')
            ->join('menus', 'menus.id = order_items.menu_id')
            ->join('categories', 'categories.id = menus.category_id')
            ->join('orders', 'orders.id = order_items.order_id')
            ->where('categories.type', 'makanan')
            ->whereIn('order_items.item_status', ['pending', 'diproses'])
            ->orderBy('order_items.created_at', 'DESC');
        $items = $this->findAll();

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

    public function getItemsForQC(): array
    {
        $this->select('order_items.*, orders.pager_number, orders.customer_name, orders.token, orders.order_status')
            ->join('orders', 'orders.id = order_items.order_id')
            ->where('order_items.item_status', 'selesai')
            ->where('orders.order_status', 'active')
            ->orderBy('order_items.updated_at', 'DESC');
        $items = $this->findAll();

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

    public function countByStatus(string $status): int
    {
        return $this->where('item_status', $status)->countAllResults();
    }

    public function getItemsByOrderId(int $orderId): array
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

    public function getBaristaItems(): array
    {
        $this->select('order_items.*, pager_number, customer_name, orders.token')
            ->join('menus', 'menus.id = order_items.menu_id')
            ->join('categories', 'categories.id = menus.category_id')
            ->join('orders', 'orders.id = order_items.order_id')
            ->where('categories.type', 'minuman')
            ->whereIn('order_items.item_status', ['pending', 'diproses'])
            ->orderBy('order_items.created_at', 'DESC');
        $items = $this->findAll();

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