<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($pageTitle) ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        body { background: #f3f4f6; color: #1f2937; }
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: #f3f4f6; }
        ::-webkit-scrollbar-thumb { background: #d1d5db; border-radius: 3px; }
    </style>
</head>
<body class="min-h-screen flex flex-col">

    <header class="bg-white border-b border-gray-200 px-6 py-3 flex items-center justify-between shrink-0 shadow-sm">
        <h1 class="text-2xl font-bold text-gray-800 flex items-center gap-3">
            <span class="w-3 h-3 rounded-full bg-indigo-500 inline-block animate-pulse"></span>
            QC Station
        </h1>
        <span id="clock" class="text-xl font-mono text-gray-400"></span>
    </header>

    <div class="flex-1 p-4 overflow-y-auto">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4">
            <?php if (empty($orders)): ?>
            <div class="col-span-full flex flex-col items-center justify-center py-20 text-gray-400">
                <i data-lucide="clipboard-check" class="w-16 h-16 mb-3"></i>
                <p class="text-lg">Belum ada pesanan siap</p>
            </div>
            <?php else: ?>
            <?php foreach ($orders as $order): ?>
            <div class="bg-white border border-gray-200 rounded-xl shadow-sm p-4" data-order-id="<?= $order['order_id'] ?>">
                <div class="flex items-center justify-between mb-3">
                    <div class="flex items-center gap-2">
                        <span class="text-xl font-bold text-indigo-700">#<?= esc($order['pager_number'] ?: '-') ?></span>
                        <span class="text-sm font-medium px-2 py-0.5 rounded-full bg-gray-100 text-gray-600"><?= esc($order['customer_name'] ?: '-') ?></span>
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
    </div>

    <script>
    lucide.createIcons();

    function updateClock() {
        const now = new Date();
        document.getElementById('clock').textContent = now.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit', second: '2-digit' });
    }
    updateClock();
    setInterval(updateClock, 1000);

    setInterval(() => location.reload(), 10000);

    async function completeOrder(orderId, btn) {
        btn.disabled = true;
        btn.textContent = '...';
        try {
            const res = await fetch('<?= base_url('qc/orders/complete/') ?>' + orderId, {
                method: 'POST',
                headers: { 'X-Requested-With': 'XMLHttpRequest' },
            });
            const result = await res.json();
            if (result.success) {
                const card = btn.closest('[data-order-id]');
                if (card) {
                    card.style.transition = 'opacity 0.3s';
                    card.style.opacity = '0';
                    setTimeout(() => location.reload(), 300);
                }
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
    </script>

</body>
</html>
