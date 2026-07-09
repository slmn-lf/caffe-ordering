# Integrasi Pembayaran Midtrans Snap — Redirect Flow (Tanpa Ngrok)

## Ringkasan

Integrasi pembayaran menggunakan **Midtrans Snap Redirect Flow**. Tidak memerlukan ngrok atau webhook — Midtrans akan redirect user kembali ke aplikasi setelah pembayaran selesai.

---

## Flow

```
Customer → Pilih menu + options → Cart → Klik "Pesan Sekarang"
  │
  ├─ 1. Frontend fetch POST /order/submit
  │     body: { table_token, items: [{ menu_id, qty, options }] }
  │
  ├─ 2. Backend simpan order (payment_status = pending)
  │     Call Midtrans Snap API → dapat redirect_url
  │     Return JSON: { success, redirect_url, order_id }
  │
  ├─ 3. Frontend redirect ke redirect_url (simulation.sandbox.midtrans.com)
  │
  ├─ 4. User pilih metode pembayaran (QRIS, GoPay, Bank Transfer, dll)
  │     Bayar pakai kartu simulasi (apa saja berhasil)
  │
  ├─ 5. Midtrans redirect ke:
  │     GET /payment/finish/{order_id}?transaction_status=settlement&...
  │
  ├─ 6. Backend update payment_status = paid
  │     Redirect ke /order/success/{token}
  │
  └─ 7. User lihat halaman sukses (konfirmasi pesanan)
```

---

## File yang Diubah/Dibuat

| # | File | Aksi | Keterangan |
|---|------|------|------------|
| 1 | `app/Config/Midtrans.php` | **NEW** | Konfigurasi server_key, client_key, snap URL |
| 2 | `app/Controllers/Payment.php` | **NEW** | Controller untuk call Snap API + handle finish redirect |
| 3 | `app/Controllers/Order.php` | **EDIT** | Ubah `submit()`: payment_status = pending, return redirect_url |
| 4 | `app/Views/Order/index.php` | **EDIT** | Ubah `checkout()`: redirect ke Snap URL |
| 5 | `app/Config/Routes.php` | **EDIT** | Tambah route `payment/snap` dan `payment/finish` |
| 6 | `app/Config/Filters.php` | **EDIT** | CSRF except `order/submit` dan `payment/notification` |

---

## Detail Implementasi

### 1. Config — `app/Config/Midtrans.php`

```php
<?php

namespace Config;

class Midtrans
{
    public string $serverKey    = 'SB-Mid-server-xxxxxxxxxxxxx';
    public string $clientKey    = 'SB-Mid-client-xxxxxxxxxxxxx';
    public bool   $isProduction = false;
    public string $snapApiUrl   = 'https://app.sandbox.midtrans.com/snap/v1/transaction';
}
```

Isi `serverKey` dan `clientKey` dari dashboard Midtrans (Sandbox):
- Login ke https://dashboard.midtrans.com
- Masuk ke Settings → Access Keys
- Copy Server Key & Client Key (mode Sandbox)

### 2. Controller — `app/Controllers/Payment.php`

```php
<?php

namespace App\Controllers;

use App\Models\OrderModel;
use Config\Midtrans;

class Payment extends BaseController
{
    public function snap(int $orderId)
    {
        $orderModel = new OrderModel();
        $midtrans   = new Midtrans();

        $order = $orderModel->find($orderId);
        if (!$order || $order->payment_status !== 'pending') {
            return redirect()->to('/');
        }

        $params = [
            'transaction_details' => [
                'order_id'     => $orderId,
                'gross_amount' => (int) $order->total,
            ],
            'credit_card' => ['secure' => true],
            'callbacks' => [
                'finish' => base_url('payment/finish/' . $orderId),
            ],
        ];

        $curl = curl_init();
        curl_setopt_array($curl, [
            CURLOPT_URL            => $midtrans->snapUrl,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST           => true,
            CURLOPT_HTTPHEADER     => [
                'Content-Type: application/json',
                'Accept: application/json',
                'Authorization: Basic ' . base64_encode($midtrans->serverKey . ':'),
            ],
            CURLOPT_POSTFIELDS     => json_encode($params),
        ]);

        $response = curl_exec($curl);
        $httpCode = curl_getinfo($curl, CURLINFO_HTTP_CODE);
        curl_close($curl);

        if ($httpCode !== 201) {
            log_message('error', 'Midtrans Snap error: ' . $response);
            return redirect()->back()->with('error', 'Gagal memproses pembayaran.');
        }

        $result = json_decode($response, true);
        $redirectUrl = $result['redirect_url'] ?? '';

        if (!$redirectUrl) {
            return redirect()->back()->with('error', 'Gagal mendapatkan halaman pembayaran.');
        }

        return redirect()->to($redirectUrl);
    }

    public function finish(int $orderId)
    {
        $orderModel = new OrderModel();
        $order = $orderModel->find($orderId);

        if (!$order) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Pesanan tidak ditemukan.');
        }

        // Update payment_status jadi paid
        if ($order->payment_status !== 'paid') {
            $orderModel->update($orderId, ['payment_status' => 'paid']);
        }

        // Redirect ke halaman sukses
        return redirect()->to('order/success/' . $order->token);
    }
}
```

### 3. Update Controller — `app/Controllers/Order.php` — `submit()`

**Saat ini** (line 196):
```php
'payment_status' => 'paid',
'payment_method' => 'midtrans',
```

**Diubah jadi**:
```php
'payment_status' => 'pending',
'payment_method' => 'midtrans',
```

Dan return juga tambah `order_id`:
```php
return $this->response->setJSON([
    'success' => true,
    'token'   => $token,
    'order_id' => $orderId,
]);
```

### 4. Update View — `app/Views/Order/index.php` — `checkout()`

```js
const result = await res.json();

if (result.success) {
    // Redirect ke Midtrans Snap (redirect flow)
    window.location.href = BASE_URL + 'payment/snap/' + result.order_id;
} else {
    alert(result.message || 'Gagal memproses pesanan.');
}
```

### 5. Routes — `app/Config/Routes.php`

```php
$routes->get('payment/snap/(:num)', 'Payment::snap/$1');
$routes->get('payment/finish/(:num)', 'Payment::finish/$1');
```

### 6. Filters — `app/Config/Filters.php`

```php
'csrf' => ['except' => ['login', 'order/submit', 'payment/notification']],
```

> **Catatan**: `payment/notification` ditambahkan untuk jaga-jaga jika nanti migrasi ke webhook.

---

## Testing di Simulation

1. **Order** item di halaman customer (via QR / link meja)
2. Klik **Pesan Sekarang**
3. Redirect ke `simulation.sandbox.midtrans.com`
4. Di halaman Snap:
   - **Pilih metode**: QRIS, Bank Transfer, GoPay, Kartu Kredit, dll
   - **QRIS**: klik "Bayar" → QR muncul → simulation auto success
   - **Bank Transfer**: klik "Bayar" → dapat virtual account
5. Setelah "bayar", redirect balik ke `payment/finish/{order_id}`
6. Halaman sukses muncul dengan status `paid`

### Kartu/Kode Simulasi

| Metode | Input | Hasil |
|--------|-------|-------|
| **Kartu Kredit** | 4811 1111 1111 1114, CVV 123, bulan/tahun berapa saja > skrg | `capture` success |
| **Bank Transfer** | Klik "Bayar", tunggu | `settlement` otomatis setelah timeout simulation |
| **QRIS / GoPay** | Klik "Bayar" | `settlement` otomatis |

---

## Catatan

| Item | Detail |
|------|--------|
| **Server Key** | Jangan commit ke git. Simpan di `.env` sebagai `midtrans.serverKey` |
| **Midtrans Dashboard** | https://dashboard.midtrans.com → Settings → Environment Key |
| **Status Order** | `pending` → (bayar di Snap) → `paid` |
| **Midtrans Simulation** | Semua pembayaran simulation akan dianggap berhasil |
| **Error Handling** | Jika Snap gagal, user kembali ke halaman cart dengan pesan error |
| **CSRF** | Hanya `POST /order/submit` yang di-exclude, GET/POST payment endpoint aman |