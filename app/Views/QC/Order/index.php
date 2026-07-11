<?= $this->extend('Layouts/dashboard') ?>

<?= $this->section('content') ?>
<div class="flex items-center justify-between mb-4">
    <h2 class="text-xl font-semibold text-gray-800">Pesanan Siap</h2>
    <a href="<?= base_url('qc/orders?display=1') ?>" target="_blank"
       class="inline-flex items-center gap-1.5 px-3 py-1.5 text-sm font-medium text-gray-600 bg-white border border-gray-200 rounded-lg hover:bg-gray-50 hover:text-gray-800 transition-colors shadow-sm">
        <i data-lucide="external-link" class="w-4 h-4"></i>
        Fullscreen
    </a>
</div>

<div id="qcGrid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
    <?php if (empty($orders)): ?>
    <div id="emptyState" class="col-span-full flex flex-col items-center justify-center py-20 text-gray-400">
        <i data-lucide="clipboard-check" class="w-16 h-16 mb-3"></i>
        <p class="text-lg">Belum ada pesanan siap</p>
    </div>
    <?php else: ?>
    <?php foreach ($orders as $order): ?>
    <div class="qc-card bg-white border border-gray-200 rounded-xl shadow-sm p-4" data-order-id="<?= $order['order_id'] ?>">
        <div class="flex items-center justify-between mb-3">
            <div class="flex items-center gap-2">
                <span class="text-xl font-bold text-indigo-700">#<?= esc($order['pager_number'] ?: '-') ?></span>
                <span class="text-xs font-medium px-2 py-0.5 rounded-full bg-gray-100 text-gray-600"><?= esc($order['customer_name'] ?: '-') ?></span>
            </div>
            <span class="text-xs text-gray-400"><?= count($order['items']) ?> item</span>
        </div>
        <div class="space-y-1 mb-4">
            <?php foreach ($order['items'] as $item): ?>
            <div class="flex items-center justify-between text-sm">
                <span class="text-gray-700"><?= (int) $item->quantity ?>x <?= esc($item->menu_name) ?></span>
                <?php if (!empty($item->options)): ?>
                <div class="flex flex-wrap gap-1">
                    <?php foreach ($item->options as $opt): ?>
                    <span class="text-xs font-medium px-1.5 py-0.5 rounded-full bg-gray-100 text-gray-500"><?= esc($opt->label) ?></span>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
            </div>
            <?php endforeach; ?>
        </div>
        <button onclick="completeOrder(<?= $order['order_id'] ?>, this)"
            class="w-full px-4 py-2 rounded-lg text-sm font-bold text-white bg-indigo-600 hover:bg-indigo-700 transition-colors">
            Ambil
        </button>
    </div>
    <?php endforeach; ?>
    <?php endif; ?>
</div>

<script>
const BASE_URL = <?= json_encode(base_url()) ?>;

lucide.createIcons();

// ── Complete Action (AJAX) ──
async function completeOrder(orderId, btn) {
    btn.disabled = true;
    btn.textContent = '...';
    try {
        const res = await fetch(BASE_URL + 'qc/orders/complete/' + orderId, {
            method: 'POST',
            headers: { 'X-Requested-With': 'XMLHttpRequest' },
        });
        const result = await res.json();
        if (result.success) {
            removeCard(orderId);
        } else {
            alert(result.message);
            btn.disabled = false;
            btn.textContent = 'Ambil';
        }
    } catch (e) {
        alert('Terjadi kesalahan.');
        btn.disabled = false;
        btn.textContent = 'Ambil';
    }
}

// ── Polling tiap 15 detik ──
async function pollOrders() {
    try {
        const res = await fetch(BASE_URL + 'qc/orders/api');
        const orders = await res.json();
        syncCards(orders);
    } catch (e) {
        // silent
    }
}

function syncCards(orders) {
    const grid = document.getElementById('qcGrid');
    const existingIds = new Set();
    grid.querySelectorAll('.qc-card').forEach(el =>
        existingIds.add(el.dataset.orderId)
    );
    const serverIds = new Set(orders.map(o => String(o.order_id)));

    // Hapus card yang sudah tidak ada di server
    existingIds.forEach(id => {
        if (!serverIds.has(id)) {
            const el = grid.querySelector(`.qc-card[data-order-id="${id}"]`);
            if (el) {
                el.style.transition = 'opacity 0.3s';
                el.style.opacity = '0';
                setTimeout(() => el.remove(), 300);
            }
        }
    });

    // Tambah card baru
    orders.forEach(order => {
        const sid = String(order.order_id);
        if (!existingIds.has(sid)) {
            const card = buildCard(order);
            grid.insertBefore(card, grid.firstChild);
        }
    });

    // Toggle empty state
    const remaining = grid.querySelectorAll('.qc-card').length;
    let emptyEl = document.getElementById('emptyState');
    if (remaining === 0 && !emptyEl) {
        emptyEl = document.createElement('div');
        emptyEl.id = 'emptyState';
        emptyEl.className = 'col-span-full flex flex-col items-center justify-center py-20 text-gray-400';
        emptyEl.innerHTML = '<i data-lucide="clipboard-check" class="w-16 h-16 mb-3"></i><p class="text-lg">Belum ada pesanan siap</p>';
        grid.appendChild(emptyEl);
        lucide.createIcons();
    } else if (remaining > 0 && emptyEl) {
        emptyEl.remove();
    }
}

function buildCard(order) {
    const card = document.createElement('div');
    card.className = 'qc-card bg-white border border-gray-200 rounded-xl shadow-sm p-4';
    card.dataset.orderId = order.order_id;

    let itemsHtml = '';
    order.items.forEach(item => {
        let optionsHtml = '';
        if (item.options && item.options.length) {
            optionsHtml = '<div class="flex flex-wrap gap-1">' +
                item.options.map(opt =>
                    '<span class="text-xs font-medium px-1.5 py-0.5 rounded-full bg-gray-100 text-gray-500">' +
                    escapeHtml(opt.label) + '</span>'
                ).join('') +
                '</div>';
        }
        itemsHtml += '<div class="flex items-center justify-between text-sm">' +
            '<span class="text-gray-700">' + item.quantity + 'x ' + escapeHtml(item.menu_name) + '</span>' +
            optionsHtml +
            '</div>';
    });

    card.innerHTML =
        '<div class="flex items-center justify-between mb-3">' +
            '<div class="flex items-center gap-2">' +
                '<span class="text-xl font-bold text-indigo-700">#' + escapeHtml(order.pager_number || '-') + '</span>' +
                '<span class="text-xs font-medium px-2 py-0.5 rounded-full bg-gray-100 text-gray-600">' + escapeHtml(order.customer_name || '-') + '</span>' +
            '</div>' +
            '<span class="text-xs text-gray-400">' + order.items.length + ' item</span>' +
        '</div>' +
        '<div class="space-y-1 mb-4">' + itemsHtml + '</div>' +
        '<button onclick="completeOrder(' + order.order_id + ', this)" class="w-full px-4 py-2 rounded-lg text-sm font-bold text-white bg-indigo-600 hover:bg-indigo-700 transition-colors">Ambil</button>';

    return card;
}

function removeCard(orderId) {
    const el = document.querySelector(`.qc-card[data-order-id="${orderId}"]`);
    if (el) {
        el.style.transition = 'opacity 0.3s';
        el.style.opacity = '0';
        setTimeout(() => {
            el.remove();
            const remaining = document.querySelectorAll('.qc-card').length;
            if (remaining === 0) {
                const grid = document.getElementById('qcGrid');
                const emptyEl = document.createElement('div');
                emptyEl.id = 'emptyState';
                emptyEl.className = 'col-span-full flex flex-col items-center justify-center py-20 text-gray-400';
                emptyEl.innerHTML = '<i data-lucide="clipboard-check" class="w-16 h-16 mb-3"></i><p class="text-lg">Belum ada pesanan siap</p>';
                grid.appendChild(emptyEl);
                lucide.createIcons();
            }
        }, 300);
    }
}

function escapeHtml(str) {
    const div = document.createElement('div');
    div.textContent = str;
    return div.innerHTML;
}

// Start polling
setInterval(pollOrders, 15000);
</script>
<?= $this->endSection() ?>
