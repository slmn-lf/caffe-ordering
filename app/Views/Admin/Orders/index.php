<?= $this->extend('Layouts/dashboard') ?>

<?= $this->section('content') ?>
<div class="flex items-center justify-between mb-4">
    <h2 class="text-xl font-semibold text-gray-800">Semua Pesanan</h2>
</div>

<div class="bg-white border border-gray-200 rounded-xl shadow-sm p-4 mb-4">
    <form method="GET" class="flex flex-wrap gap-3 items-end">
        <div>
            <label class="block text-xs font-medium text-gray-500 mb-1">Dari Tanggal</label>
            <input type="date" name="date_from" value="<?= esc($dateFrom) ?>"
                class="border border-gray-200 rounded-lg px-3 py-1.5 text-sm">
        </div>
        <div>
            <label class="block text-xs font-medium text-gray-500 mb-1">Sampai Tanggal</label>
            <input type="date" name="date_to" value="<?= esc($dateTo) ?>"
                class="border border-gray-200 rounded-lg px-3 py-1.5 text-sm">
        </div>
        <div>
            <label class="block text-xs font-medium text-gray-500 mb-1">Pembayaran</label>
            <select name="payment_status" class="border border-gray-200 rounded-lg px-3 py-1.5 text-sm">
                <option value="">Semua</option>
                <option value="pending" <?= $paymentStatus === 'pending' ? 'selected' : '' ?>>Pending</option>
                <option value="paid" <?= $paymentStatus === 'paid' ? 'selected' : '' ?>>Paid</option>
                <option value="failed" <?= $paymentStatus === 'failed' ? 'selected' : '' ?>>Failed</option>
            </select>
        </div>
        <div>
            <label class="block text-xs font-medium text-gray-500 mb-1">Via</label>
            <select name="order_via" class="border border-gray-200 rounded-lg px-3 py-1.5 text-sm">
                <option value="">Semua</option>
                <option value="qr" <?= $orderVia === 'qr' ? 'selected' : '' ?>>QR</option>
                <option value="kasir" <?= $orderVia === 'kasir' ? 'selected' : '' ?>>Kasir</option>
            </select>
        </div>
        <button type="submit" class="px-4 py-1.5 bg-indigo-600 text-white text-sm font-medium rounded-lg hover:bg-indigo-700 transition-colors">
            Filter
        </button>
        <a href="<?= base_url('admin/orders') ?>" class="px-4 py-1.5 bg-gray-100 text-gray-600 text-sm font-medium rounded-lg hover:bg-gray-200 transition-colors">
            Reset
        </a>
    </form>
</div>

<div class="bg-white border border-gray-200 rounded-xl shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="bg-gray-50 border-b border-gray-200 text-left text-gray-600 font-medium">
                    <th class="px-4 py-3">ID</th>
                    <th class="px-4 py-3">Pemesan</th>
                    <th class="px-4 py-3">Pager</th>
                    <th class="px-4 py-3">Via</th>
                    <th class="px-4 py-3">Pembayaran</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3">Total</th>
                    <th class="px-4 py-3">Tanggal</th>
                    <th class="px-4 py-3">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                <?php if (empty($orders)): ?>
                <tr>
                    <td colspan="9" class="px-4 py-12 text-center text-gray-400">
                        <i data-lucide="shopping-cart" class="w-10 h-10 mx-auto mb-2"></i>
                        <p>Tidak ada pesanan</p>
                    </td>
                </tr>
                <?php else: ?>
                <?php foreach ($orders as $order): ?>
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-3 font-mono text-xs text-gray-500">#<?= $order->id ?></td>
                    <td class="px-4 py-3 text-gray-700"><?= esc($order->customer_name ?: '-') ?></td>
                    <td class="px-4 py-3 text-gray-600"><?= esc($order->pager_number ?: '-') ?></td>
                    <td class="px-4 py-3">
                        <span class="text-xs font-medium px-2 py-0.5 rounded-full <?= $order->order_via === 'kasir' ? 'bg-purple-100 text-purple-700' : 'bg-blue-100 text-blue-700' ?>">
                            <?= ucfirst($order->order_via) ?>
                        </span>
                    </td>
                    <td class="px-4 py-3">
                        <span class="text-xs font-medium px-2 py-0.5 rounded-full <?= $order->payment_status === 'paid' ? 'bg-green-100 text-green-700' : ($order->payment_status === 'pending' ? 'bg-yellow-100 text-yellow-700' : 'bg-red-100 text-red-700') ?>">
                            <?= ucfirst($order->payment_status) ?>
                        </span>
                    </td>
                    <td class="px-4 py-3">
                        <span class="text-xs font-medium px-2 py-0.5 rounded-full <?= $order->order_status === 'completed' ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-600' ?>">
                            <?= $order->order_status === 'completed' ? 'Selesai' : 'Aktif' ?>
                        </span>
                    </td>
                    <td class="px-4 py-3 font-medium text-gray-800">Rp <?= number_format($order->total, 0, ',', '.') ?></td>
                    <td class="px-4 py-3 text-gray-400 text-xs"><?= date('d/m/Y H:i', strtotime($order->created_at)) ?></td>
                    <td class="px-4 py-3">
                        <a href="<?= base_url('admin/orders/' . $order->id) ?>"
                            class="text-indigo-600 hover:text-indigo-800 text-sm font-medium">
                            Detail
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
lucide.createIcons();
</script>
<?= $this->endSection() ?>
