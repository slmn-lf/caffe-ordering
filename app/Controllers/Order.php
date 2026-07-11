<?php

namespace App\Controllers;

use CodeIgniter\Exceptions\PageNotFoundException;
use App\Models\CafeTableModel;
use App\Models\CategoryModel;
use App\Models\MenuModel;
use App\Models\MenuOptionAssignmentModel;
use App\Models\MenuOptionGroupModel;
use App\Models\MenuOptionValueModel;
use App\Models\OrderModel;
use App\Models\OrderItemModel;
use App\Models\OrderItemOptionModel;

class Order extends BaseController
{
    public function index(string $token)
    {
        $tableModel = new CafeTableModel();

        $table = $tableModel->select('tables.*, areas.name as area_name')
            ->join('areas', 'areas.id = tables.area_id')
            ->where('tables.token', $token)
            ->where('tables.is_active', true)
            ->first();

        if (!$table) {
            throw new PageNotFoundException('Meja tidak ditemukan atau tidak aktif');
        }

        $catModel = new CategoryModel();
        $menuModel = new MenuModel();
        $assignmentModel = new MenuOptionAssignmentModel();

        $categories = $catModel->orderBy('id', 'ASC')->findAll();

        $groupedMenus = [];
        foreach ($categories as $cat) {
            $menus = $menuModel->select('menus.*, categories.name as category_name, categories.type as category_type')
                ->join('categories', 'categories.id = menus.category_id')
                ->where('menus.category_id', $cat->id)
                ->where('menus.is_active', 1)
                ->orderBy('menus.name', 'ASC')
                ->findAll();

            if (!empty($menus)) {
                foreach ($menus as $menu) {
                    $optionData = $this->getOptionDataForMenu($menu->id);
                    $menu->option_group_ids = $optionData['group_ids'];
                    $menu->default_modifier = $optionData['default_modifier'];
                    $menu->options_data = $optionData['options_data'];
                }
                $groupedMenus[$cat->type][] = [
                    'category' => $cat,
                    'menus'    => $menus,
                ];
            }
        }

        return view('Order/index', [
            'pageTitle'    => $table->table_name,
            'table'        => $table,
            'categories'   => $categories,
            'groupedMenus' => $groupedMenus,
        ]);
    }

    private function getOptionDataForMenu(int $menuId): array
    {
        $assignmentModel = new MenuOptionAssignmentModel();
        $groupModel = new MenuOptionGroupModel();
        $valueModel = new MenuOptionValueModel();

        $groupIds = $assignmentModel->getGroupIdsForMenu($menuId);
        $defaultModifier = 0;
        $optionsData = [];

        foreach ($groupIds as $gid) {
            $group = $groupModel->getWithValues($gid);
            if (!$group) continue;

            foreach ($group->values as $v) {
                if ($v->is_default && $v->price_modifier > 0) {
                    $defaultModifier += (int) $v->price_modifier;
                }
            }

            $optionsData[] = [
                'group'  => $group,
                'values' => $group->values,
            ];
        }

        return [
            'group_ids'        => $groupIds,
            'default_modifier' => $defaultModifier,
            'options_data'     => $optionsData,
        ];
    }

    public function submit()
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setJSON(['success' => false, 'message' => 'Invalid request']);
        }

        $json = $this->request->getJSON(true);
        if (!$json || empty($json['items'])) {
            return $this->response->setJSON(['success' => false, 'message' => 'Cart kosong.']);
        }

        $customerName = trim($json['customer_name'] ?? '');
        if ($customerName === '') {
            return $this->response->setJSON(['success' => false, 'message' => 'Nama pemesan harus diisi.']);
        }

        $tableToken = $json['table_token'] ?? '';
        $tableModel = new CafeTableModel();
        $table = $tableModel->where('token', $tableToken)->where('is_active', true)->first();

        if (!$table) {
            return $this->response->setJSON(['success' => false, 'message' => 'Meja tidak ditemukan.']);
        }

        $menuModel = new MenuModel();
        $valueModel = new MenuOptionValueModel();
        $items = $json['items'];
        $grandTotal = 0;
        $orderItemsData = [];
        $errors = [];

        foreach ($items as $i => $item) {
            $menuId = (int) ($item['menu_id'] ?? 0);
            $qty = (int) ($item['qty'] ?? 1);
            if ($qty < 1) $qty = 1;

            $menu = $menuModel->find($menuId);
            if (!$menu || !$menu->is_active) {
                $errors[] = "Menu #{$menuId} tidak valid.";
                continue;
            }

            $optionsTotal = 0;
            $selectedOptions = [];
            $optionInputs = $item['options'] ?? [];

            foreach ($optionInputs as $opt) {
                $valueId = (int) ($opt['value_id'] ?? 0);
                if ($valueId <= 0) continue;

                $value = $valueModel->find($valueId);
                if (!$value) continue;

                $basePrice = (int) $value->price_modifier;
                $optionsTotal += $basePrice;
                $selectedOptions[] = [
                    'group_id'        => (int) $value->group_id,
                    'option_value_id' => (int) $value->id,
                    'label'           => $value->label,
                    'price_modifier'  => $basePrice,
                ];
            }

            $itemTotal = ($menu->price + $optionsTotal) * $qty;
            $grandTotal += $itemTotal;

            $orderItemsData[] = [
                'menu_id'         => $menuId,
                'menu_name'       => $menu->name,
                'base_price'      => (int) $menu->price,
                'modifiers_total' => $optionsTotal * $qty,
                'total_price'     => $itemTotal,
                'quantity'        => $qty,
                'item_status'     => 'pending',
                'selectedOptions' => $selectedOptions,
            ];
        }

        if (!empty($errors)) {
            return $this->response->setJSON(['success' => false, 'message' => implode(' ', $errors)]);
        }

        if (empty($orderItemsData)) {
            return $this->response->setJSON(['success' => false, 'message' => 'Tidak ada item valid untuk dipesan.']);
        }

        $orderModel = new OrderModel();
        $orderItemModel = new OrderItemModel();
        $orderOptionModel = new OrderItemOptionModel();

        $db = db_connect();
        $db->transBegin();

        try {
            $token = substr(md5(uniqid(mt_rand(), true)), 0, 12);

            $orderId = $orderModel->insert([
                'table_id'       => $table->id,
                'order_via'      => 'qr',
                'customer_name'  => $customerName,
                'payment_status' => 'paid',
                'payment_method' => 'midtrans',
                'total'          => $grandTotal,
                'token'          => $token,
            ]);

            foreach ($orderItemsData as $data) {
                $options = $data['selectedOptions'];
                unset($data['selectedOptions']);

                $data['order_id'] = $orderId;
                $itemId = $orderItemModel->insert($data);

                foreach ($options as $opt) {
                    $opt['order_item_id'] = $itemId;
                    $orderOptionModel->insert($opt);
                }
            }

            $db->transCommit();

            return $this->response->setJSON([
                'success' => true,
                'token'   => $token,
            ]);
        } catch (\Throwable $e) {
            $db->transRollback();
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Gagal menyimpan pesanan: ' . $e->getMessage(),
            ]);
        }
    }

    public function success(string $token)
    {
        $orderModel = new OrderModel();
        $order = $orderModel->findByToken($token);

        if (!$order) {
            throw new PageNotFoundException('Pesanan tidak ditemukan.');
        }

        $itemModel = new OrderItemModel();
        $items = $itemModel->getWithOptions($order->id);

        $tableModel = new CafeTableModel();
        $table = $tableModel->find($order->table_id);

        return view('Order/success', [
            'pageTitle' => 'Pesanan Berhasil',
            'order'     => $order,
            'items'     => $items,
            'table'     => $table,
        ]);
    }
}