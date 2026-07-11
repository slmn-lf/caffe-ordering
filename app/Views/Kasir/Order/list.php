<?= $this->extend('Layouts/dashboard') ?>

<?= $this->section('content') ?>
<div class="flex items-center justify-between mb-4">
    <h2 class="text-xl font-semibold text-gray-800">Pesanan Siap Ambil</h2>
    <span id="orderCount" class="text-sm text-gray-500 bg-white border border-gray-200 rounded-lg px-3 py-1.5">
        <?= count($orders) ?> pesanan
    </span>
</div>

<div class="bg-white border border-gray-200 rounded-xl shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="bg-gray-50 border-b border-gray-200 text-left text-gray-600 font-medium">
                    <th class="px-4 py-3">Pager</th>
                    <th class="px-4 py-3">Pemesan</th>
                    <th class="px-4 py-3">Items</th>
                    <th class="px-4 py-3">Total</th>
                    <th class="px-4 py-3">Waktu Siap</th>
                    <th class="px-4 py-3">Status</th>
                </tr>
            </thead>
            <tbody id="orderBody" class="divide-y divide-gray-200">
                <?php if (empty($orders)): ?>
                <tr id="emptyRow">
                    <td colspan="6" class="px-4 py-12 text-center text-gray-400">
                        <i data-lucide="package-open" class="w-10 h-10 mx-auto mb-2"></i>
                        <p>Belum ada pesanan siap ambil</p>
                    </td>
                </tr>
                <?php else: ?>
                <?php foreach ($orders as $order): ?>
                <tr class="order-row hover:bg-gray-50" data-order-id="<?= $order->id ?>">
                    <td class="px-4 py-3 font-bold text-indigo-700">#<?= esc($order->pager_number ?: '-') ?></td>
                    <td class="px-4 py-3 text-gray-700"><?= esc($order->customer_name ?: '-') ?></td>
                    <td class="px-4 py-3 text-gray-600"><?= $order->item_count ?> item</td>
                    <td class="px-4 py-3 font-medium text-gray-800">Rp <?= number_format($order->total, 0, ',', '.') ?></td>
                    <td class="px-4 py-3 text-gray-400 text-xs">
                        <?= date('H:i', strtotime($order->updated_at)) ?>
                    </td>
                    <td class="px-4 py-3">
                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-medium bg-green-100 text-green-700">
                            <i data-lucide="check" class="w-3 h-3"></i>
                            Selesai
                        </span>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
const BASE_URL = <?= json_encode(base_url()) ?>;

lucide.createIcons();

async function pollOrders() {
    try {
        const res = await fetch(BASE_URL + 'kasir/order/list/api');
        const orders = await res.json();
        syncRows(orders);
    } catch (e) {
        // silent
    }
}

function syncRows(orders) {
    const tbody = document.getElementById('orderBody');
    const serverIds = new Set(orders.map(o => String(o.id)));

    // Hapus baris yang tidak ada di server
    tbody.querySelectorAll('.order-row').forEach(el => {
        if (!serverIds.has(el.dataset.orderId)) {
            el.style.transition = 'opacity 0.3s';
            el.style.opacity = '0';
            setTimeout(() => el.remove(), 300);
        }
    });

    // Tambah baris baru
    orders.forEach(order => {
        const existing = tbody.querySelector(`.order-row[data-order-id="${order.id}"]`);
        if (!existing) {
            tbody.insertBefore(buildRow(order), tbody.firstChild);
        }
    });

    // Hapus empty row jika ada data
    const emptyRow = document.getElementById('emptyRow');
    const remaining = tbody.querySelectorAll('.order-row').length;
    if (remaining > 0 && emptyRow) {
        emptyRow.remove();
    } else if (remaining === 0 && !emptyRow) {
        const row = document.createElement('tr');
        row.id = 'emptyRow';
        row.innerHTML = '<td colspan="6" class="px-4 py-12 text-center text-gray-400">' +
            '<i data-lucide="package-open" class="w-10 h-10 mx-auto mb-2"></i>' +
            '<p>Belum ada pesanan siap ambil</p></td>';
        tbody.appendChild(row);
        lucide.createIcons();
    }

    // Update count
    const countEl = document.getElementById('orderCount');
    if (countEl) countEl.textContent = remaining + ' pesanan';
}

function buildRow(order) {
    const row = document.createElement('tr');
    row.className = 'order-row hover:bg-gray-50';
    row.dataset.orderId = order.id;
    row.innerHTML =
        '<td class="px-4 py-3 font-bold text-indigo-700">#' + escapeHtml(order.pager_number || '-') + '</td>' +
        '<td class="px-4 py-3 text-gray-700">' + escapeHtml(order.customer_name || '-') + '</td>' +
        '<td class="px-4 py-3 text-gray-600">' + order.item_count + ' item</td>' +
        '<td class="px-4 py-3 font-medium text-gray-800">Rp ' + numberFormat(order.total) + '</td>' +
        '<td class="px-4 py-3 text-gray-400 text-xs">' + formatTime(order.updated_at) + '</td>' +
        '<td class="px-4 py-3"><span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-medium bg-green-100 text-green-700">' +
            '<i data-lucide="check" class="w-3 h-3"></i> Selesai</span></td>';
    // Lucide icons will be created after batch insert
    return row;
}

function escapeHtml(str) {
    const div = document.createElement('div');
    div.textContent = str;
    return div.innerHTML;
}

function numberFormat(n) {
    return n.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
}

function formatTime(dateStr) {
    if (!dateStr) return '-';
    const d = new Date(dateStr);
    return String(d.getHours()).padStart(2, '0') + ':' + String(d.getMinutes()).padStart(2, '0');
}

// Polling tiap 15 detik
setInterval(() => {
    pollOrders().then(() => lucide.createIcons());
}, 15000);
</script>
<?= $this->endSection() ?>
