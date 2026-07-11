<?php

namespace App\Controllers\QC;

use App\Models\OrderItemModel;
use App\Models\OrderModel;

class Order extends \App\Controllers\BaseController
{
    public function index()
    {
        $role = session()->get('role');
        if ($role !== 'admin' && $role !== 'qc' && !has_permission('orders', 'read')) {
            return redirect()->to('/dashboard')->with('error', 'Anda tidak memiliki akses ke halaman tersebut');
        }

        $itemModel = new OrderItemModel();
        $allItems = $itemModel->getItemsForQC();

        $orders = $this->groupByOrder($allItems);

        $isDisplay = $this->request->getGet('display') === '1';
        $view = $isDisplay ? 'QC/Order/display' : 'QC/Order/index';

        return view($view, [
            'pageTitle' => 'QC Station',
            'orders'    => $orders,
            'name'      => session()->get('name'),
            'role'      => $role,
        ]);
    }

    public function api()
    {
        $itemModel = new OrderItemModel();
        $allItems = $itemModel->getItemsForQC();
        $orders = $this->groupByOrder($allItems);

        return $this->response->setJSON($orders);
    }

    public function complete(int $orderId)
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setJSON(['success' => false, 'message' => 'Invalid request']);
        }

        $orderModel = new OrderModel();
        $order = $orderModel->find($orderId);

        if (!$order) {
            return $this->response->setJSON(['success' => false, 'message' => 'Pesanan tidak ditemukan.']);
        }

        if ($order->order_status !== 'active') {
            return $this->response->setJSON(['success' => false, 'message' => 'Pesanan sudah selesai.']);
        }

        $orderModel->update($orderId, ['order_status' => 'completed']);

        return $this->response->setJSON(['success' => true]);
    }

    private function groupByOrder(array $items): array
    {
        $grouped = [];
        foreach ($items as $item) {
            $orderId = $item->order_id;
            if (!isset($grouped[$orderId])) {
                $grouped[$orderId] = [
                    'order_id'     => $orderId,
                    'token'        => $item->token,
                    'pager_number' => $item->pager_number,
                    'customer_name'=> $item->customer_name,
                    'order_status' => $item->order_status,
                    'items'        => [],
                ];
            }
            $grouped[$orderId]['items'][] = $item;
        }
        return array_values($grouped);
    }
}
