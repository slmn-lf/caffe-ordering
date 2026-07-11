<?php

namespace App\Controllers;

use App\Models\OrderModel;
use App\Models\OrderItemModel;

class Dashboard extends BaseController
{
    public function index()
    {
        $allowedRoles = ['admin', 'barista', 'kasir', 'kitchen', 'qc'];
        $role = strtolower((string) session()->get('role'));

        if (!in_array($role, $allowedRoles, true)) {
            $role = 'guest';
        }

        $orderModel = new OrderModel();
        $itemModel = new OrderItemModel();

        $todayOrders = [];
        $stats = [];

        if ($role === 'admin') {
            $todayOrders = $orderModel->getOrdersToday();
            $totalRevenue = array_sum(array_column($todayOrders, 'total'));
            $pendingItems = $itemModel->countByStatus('pending');
            $stats = [
                'total_orders'   => count($todayOrders),
                'total_revenue'  => $totalRevenue,
                'pending_items'  => $pendingItems,
            ];
        } elseif ($role === 'kasir') {
            $todayOrders = $orderModel->getOrdersToday();
            $kasirOrders = array_filter($todayOrders, fn($o) => $o->order_via === 'kasir');
            $stats = [
                'today_kasir_orders' => count($kasirOrders),
                'today_total'        => count($todayOrders),
            ];
        } elseif ($role === 'kitchen') {
            $pendingItems = $itemModel->countByStatus('pending');
            $items = $itemModel->getKitchenItems();
            $stats = [
                'pending_items' => count($items),
            ];
        } elseif ($role === 'barista') {
            $items = $itemModel->getBaristaItems();
            $stats = [
                'pending_items' => count($items),
            ];
        } elseif ($role === 'qc') {
            $items = $itemModel->getItemsForQC();
            $stats = [
                'ready_orders' => count($this->groupByOrder($items)),
            ];
        }

        return view('dashboard/index', [
            'pageTitle' => $role === 'guest' ? 'Dashboard' : 'Dashboard ' . ucfirst($role),
            'name'      => (string) session()->get('name'),
            'role'      => $role,
            'stats'     => $stats,
        ]);
    }

    private function groupByOrder(array $items): array
    {
        $grouped = [];
        foreach ($items as $item) {
            $orderId = $item->order_id;
            if (!isset($grouped[$orderId])) {
                $grouped[$orderId] = ['order_id' => $orderId, 'items' => []];
            }
            $grouped[$orderId]['items'][] = $item;
        }
        return array_values($grouped);
    }
}
