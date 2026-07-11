<?php

namespace App\Models;

use CodeIgniter\Model;

class OrderModel extends Model
{
    protected $table            = 'orders';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'object';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['table_id', 'order_via', 'customer_name', 'pager_number', 'payment_method', 'payment_status', 'order_status', 'total', 'token'];

    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    protected $skipValidation = false;

    public function findByToken(string $token): ?object
    {
        return $this->where('token', $token)->first();
    }

    public function getOrdersToday(): array
    {
        $date = date('Y-m-d');
        return $this->where('DATE(created_at)', $date)->orderBy('created_at', 'DESC')->findAll();
    }

    public function getCompletedOrders(): array
    {
        return $this->where('order_status', 'completed')
            ->orderBy('updated_at', 'DESC')
            ->findAll();
    }

    public function getAllWithFilters(?string $dateFrom = null, ?string $dateTo = null, ?string $paymentStatus = null, ?string $orderVia = null): array
    {
        if ($dateFrom) $this->where('DATE(created_at) >=', $dateFrom);
        if ($dateTo) $this->where('DATE(created_at) <=', $dateTo);
        if ($paymentStatus) $this->where('payment_status', $paymentStatus);
        if ($orderVia) $this->where('order_via', $orderVia);
        return $this->orderBy('created_at', 'DESC')->findAll();
    }

    public function getOrderDetail(int $id): ?object
    {
        return $this->where('id', $id)->first();
    }
}