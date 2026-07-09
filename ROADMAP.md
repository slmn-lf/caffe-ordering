# Caffe Ordering System — ROADMAP

## Phase 1 — Customer Order (Option Selectors + Checkout)

### 1.1 Models
- `app/Models/OrderModel.php` — `orders` table
- `app/Models/OrderItemModel.php` — `order_items` table

### 1.2 Order controller
- `app/Controllers/Order.php`:
  - Tambah `submit()` (POST) — terima JSON cart, hitung total, simpan order + items + options, pager_number = null untuk QR order, payment_status = `pending`
  - `success(string $token)` — halaman konfirmasi setelah order berhasil

### 1.3 Option selectors in modal
- `Order/index.php`:
  - Ganti placeholder alert option → render radio/checkbox per `option_group_ids` (fetch dari `MenuOptionGroupModel::getAllWithValues()` + filter by menu)
  - Tampilkan label, price modifier, default selected
  - Simpan selected options ke cart item sebagai array
  - `addFromDetail()` — include options di cart

### 1.4 Checkout
- `Order/index.php`:
  - `checkout()` → fetch POST `/order/submit` dengan JSON body
  - Response sukses → auto-redirect ke `order/success/{token}`
  - Midtrans simulation: `payment_status = paid` langsung after submit

### 1.5 Routes
```php
$routes->post('order/submit', 'Order::submit');
$routes->get('order/success/(:any)', 'Order::success/$1');
```
- `submit()` — exclude from CSRF di `Config/Filters.php`

---

## Phase 2 — Kitchen Display

### 2.1 Controller
- `app/Controllers/Kitchen/Order.php`:
  - `index()` — list `order_items` where category type = `makanan` AND `item_status` = `pending`/`diproses`
  - `proses($itemId)` — ubah status → `diproses`
  - `selesai($itemId)` → `selesai`
  - Auto-refresh tiap 10 detik (JS setInterval)

### 2.2 Model method
- `OrderItemModel::getKitchenItems()` — join menus → categories, filter type = makanan, status pending/diproses, include order info

### 2.3 View
- `app/Views/Kitchen/Order/index.php`:
  - Split 2 kolom: **Pesanan Baru** (pending) + **Sedang Diproses** (diproses)
  - Tombol "Proses" (pending → diproses), "Selesai" (diproses → selesai)
  - No sidebar, full screen, big fonts

### 2.4 Routes
```php
$routes->group('kitchen', ['filter' => 'auth'], [
    'orders' => 'Kitchen\Order::index',
    'orders/proses/(:num)' => 'Kitchen\Order::proses/$1',
    'orders/selesai/(:num)' => 'Kitchen\Order::selesai/$1',
]);
```

---

## Phase 3 — Barista Display

### 3.1 Controller
- `app/Controllers/Barista/Order.php`:
  - Sama persis dengan Kitchen tapi filter `type = minuman`

### 3.2 View
- `app/Views/Barista/Order/index.php`
  - Layout identik Kitchen Display

### 3.3 Routes
```php
$routes->group('barista', ['filter' => 'auth'], [
    'orders' => 'Barista\Order::index',
    'orders/proses/(:num)' => 'Barista\Order::proses/$1',
    'orders/selesai/(:num)' => 'Barista\Order::selesai/$1',
]);
```

---

## Phase 4 — QC Station

### 4.1 Controller
- `app/Controllers/QC/Order.php`:
  - `index()` — list semua `order_items` with `item_status = selesai`, grouped by `order_id`
  - `complete($orderId)` — tandai order siap diambil
  - Auto-refresh tiap 10 detik

### 4.2 View
- `app/Views/QC/Order/index.php`:
  - Cards per order, listing item + qty
  - Tombol "Ambil" / "Selesai"

### 4.3 Routes
```php
$routes->group('qc', ['filter' => 'auth'], [
    'orders' => 'QC\Order::index',
    'orders/complete/(:num)' => 'QC\Order::complete/$1',
]);
```

---

## Phase 5 — Kasir Manual Order

### 5.1 Controller
- `app/Controllers/Kasir/Order.php`:
  - `index()` — dashboard kasir (pending orders)
  - `create()` — form pilih menu + input pager_number manual + payment method
  - `store()` — simpan order via `kasir`
  - `list()` — daftar order siap ambil

### 5.2 View
- `app/Views/Kasir/Order/index.php`
- `app/Views/Kasir/Order/create.php`
- `app/Views/Kasir/Order/list.php`

### 5.3 Routes
```php
$routes->group('kasir', ['filter' => 'auth'], [
    'orders' => 'Kasir\Order::index',
    'orders/create' => 'Kasir\Order::create',
    'orders/store' => 'Kasir\Order::store',
    'orders/list' => 'Kasir\Order::list',
]);
```
- `kasir/orders/store` — exclude from CSRF

---

## Phase 6 — Admin Orders

### 6.1 Controller
- `app/Controllers/Admin/Orders.php`:
  - `index()` — list semua order with filters: date range, payment_status, order_via
  - `detail($id)` — detail order + items + options

### 6.2 View
- `app/Views/Admin/Orders/index.php`
- `app/Views/Admin/Orders/detail.php`

### 6.3 Routes
```php
$routes->group('admin', ['filter' => 'auth'], [
    'orders' => 'Admin\Orders::index',
    'orders/(:num)' => 'Admin\Orders::detail/$1',
]);
```

---

## Phase 7 — AuthFilter Update

### 7.1 Update `app/Filters/AuthFilter.php`
- Support `auth:kitchen`, `auth:barista`, `auth:kasir`
- Admin bypass — bisa akses semua halaman

---

## Phase 8 — Sidebar + Dashboard Polish

### 8.1 Sidebar
- Tambah menu: Orders (admin), Kitchen, Barista, QC, Kasir
- Tampilkan sesuai role user

### 8.2 Dashboard
- Kartu role-specific: jumlah pending, order hari ini, dll.

---

## Notes & Constraints

| Item | Detail |
|------|--------|
| **CSRF** | Endpoint `order/submit` dan `kasir/orders/store` harus di-exclude di `Config/Filters.php` |
| **Midtrans** | Simulation only — setelah submit langsung set `payment_status = paid` |
| **Pager number** | Input manual oleh kasir (text input) di kolom `orders.pager_number` |
| **No bottom bar** | Semua halaman customer pakai top bar + FAB |
| **Polling** | Kitchen/Barista/QC pakai `setInterval(10000)` untuk refresh status |
| **Item status** | `pending` → `diproses` → `selesai` (per-item, bukan per-order) |
| **Payment timing** | Di awal (sebelum masuk kitchen) |
