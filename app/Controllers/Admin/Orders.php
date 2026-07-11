<?php

namespace App\Controllers\Admin;

use App\Models\OrderModel;
use App\Models\OrderItemModel;

class Orders extends \App\Controllers\BaseController
{
    public function index()
    {
        $orderModel = new OrderModel();

        $dateFrom = $this->request->getGet('date_from');
        $dateTo = $this->request->getGet('date_to');
        $paymentStatus = $this->request->getGet('payment_status');
        $orderVia = $this->request->getGet('order_via');

        $orders = $orderModel->getAllWithFilters($dateFrom, $dateTo, $paymentStatus, $orderVia);

        $itemModel = new OrderItemModel();
        foreach ($orders as &$order) {
            $items = $itemModel->getItemsByOrderId($order->id);
            $order->item_count = count($items);
        }
        unset($order);

        return view('Admin/Orders/index', [
            'pageTitle'      => 'Orders',
            'orders'         => $orders,
            'dateFrom'       => $dateFrom,
            'dateTo'         => $dateTo,
            'paymentStatus'  => $paymentStatus,
            'orderVia'       => $orderVia,
        ]);
    }

    public function detail(int $id)
    {
        $orderModel = new OrderModel();
        $order = $orderModel->getOrderDetail($id);

        if (!$order) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Order tidak ditemukan.');
        }

        $itemModel = new OrderItemModel();
        $items = $itemModel->getItemsByOrderId($id);

        return view('Admin/Orders/detail', [
            'pageTitle' => 'Order #' . $order->pager_number,
            'order'     => $order,
            'items'     => $items,
        ]);
    }
}
