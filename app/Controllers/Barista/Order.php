<?php

namespace App\Controllers\Barista;

use App\Models\OrderItemModel;

class Order extends \App\Controllers\BaseController
{
    public function index()
    {
        $itemModel = new OrderItemModel();
        $allItems = $itemModel->getBaristaItems();

        $pending = [];
        $diproses = [];
        foreach ($allItems as $item) {
            if ($item->item_status === 'pending') {
                $pending[] = $item;
            } else {
                $diproses[] = $item;
            }
        }

        $pending = $this->groupByOrder($pending);
        $diproses = $this->groupByOrder($diproses);

        $isDisplay = $this->request->getGet('display') === '1';
        $view = $isDisplay ? 'Barista/Order/display' : 'Barista/Order/index';

        return view($view, [
            'pageTitle' => 'Display Barista',
            'pending'   => $pending,
            'diproses'  => $diproses,
            'name'      => session()->get('name'),
            'role'      => session()->get('role'),
        ]);
    }

    public function proses(int $itemId)
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setJSON(['success' => false, 'message' => 'Invalid request']);
        }

        $itemModel = new OrderItemModel();
        $item = $itemModel->find($itemId);

        if (!$item) {
            return $this->response->setJSON(['success' => false, 'message' => 'Item tidak ditemukan.']);
        }

        if ($item->item_status !== 'pending') {
            return $this->response->setJSON(['success' => false, 'message' => 'Item sudah diproses.']);
        }

        $itemModel->update($itemId, ['item_status' => 'diproses']);

        return $this->response->setJSON(['success' => true]);
    }

    public function selesai(int $itemId)
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setJSON(['success' => false, 'message' => 'Invalid request']);
        }

        $itemModel = new OrderItemModel();
        $item = $itemModel->find($itemId);

        if (!$item) {
            return $this->response->setJSON(['success' => false, 'message' => 'Item tidak ditemukan.']);
        }

        if ($item->item_status !== 'diproses') {
            return $this->response->setJSON(['success' => false, 'message' => 'Item tidak dalam status diproses.']);
        }

        $itemModel->update($itemId, ['item_status' => 'selesai']);

        return $this->response->setJSON(['success' => true]);
    }

    private function groupByOrder(array $items): array
    {
        $grouped = [];
        foreach ($items as $item) {
            $orderId = $item->order_id;
            if (!isset($grouped[$orderId])) {
                $grouped[$orderId] = [
                    'order_id'    => $orderId,
                    'token'       => $item->token,
                    'pager_number' => $item->pager_number,
                    'customer_name' => $item->customer_name,
                    'items'       => [],
                ];
            }
            $grouped[$orderId]['items'][] = $item;
        }
        return array_values($grouped);
    }
}
