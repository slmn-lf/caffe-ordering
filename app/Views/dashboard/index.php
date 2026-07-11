<?= $this->extend('Layouts/dashboard') ?>

<?= $this->section('content') ?>
<div>
    <h2 class="text-2xl font-bold text-gray-800 mb-1">Selamat Datang, <?= esc($name ?? 'User') ?>!</h2>
    <p class="text-gray-500 mb-6">Dashboard <?= ucfirst($role) ?></p>

    <?php if ($role === 'admin'): ?>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div class="bg-white border border-gray-200 rounded-xl shadow-sm p-5">
            <div class="flex items-center gap-3">
                <div class="p-3 bg-indigo-100 rounded-lg">
                    <i data-lucide="shopping-cart" class="w-6 h-6 text-indigo-600"></i>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Pesanan Hari Ini</p>
                    <p class="text-2xl font-bold text-gray-800"><?= $stats['total_orders'] ?? 0 ?></p>
                </div>
            </div>
        </div>
        <div class="bg-white border border-gray-200 rounded-xl shadow-sm p-5">
            <div class="flex items-center gap-3">
                <div class="p-3 bg-green-100 rounded-lg">
                    <i data-lucide="wallet" class="w-6 h-6 text-green-600"></i>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Revenue Hari Ini</p>
                    <p class="text-2xl font-bold text-gray-800">Rp <?= number_format($stats['total_revenue'] ?? 0, 0, ',', '.') ?></p>
                </div>
            </div>
        </div>
        <div class="bg-white border border-gray-200 rounded-xl shadow-sm p-5">
            <div class="flex items-center gap-3">
                <div class="p-3 bg-yellow-100 rounded-lg">
                    <i data-lucide="clock" class="w-6 h-6 text-yellow-600"></i>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Item Pending</p>
                    <p class="text-2xl font-bold text-gray-800"><?= $stats['pending_items'] ?? 0 ?></p>
                </div>
            </div>
        </div>
    </div>

    <?php elseif ($role === 'kasir'): ?>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div class="bg-white border border-gray-200 rounded-xl shadow-sm p-5">
            <div class="flex items-center gap-3">
                <div class="p-3 bg-indigo-100 rounded-lg">
                    <i data-lucide="clipboard-list" class="w-6 h-6 text-indigo-600"></i>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Pesanan Kasir Hari Ini</p>
                    <p class="text-2xl font-bold text-gray-800"><?= $stats['today_kasir_orders'] ?? 0 ?></p>
                </div>
            </div>
        </div>
        <div class="bg-white border border-gray-200 rounded-xl shadow-sm p-5">
            <div class="flex items-center gap-3">
                <div class="p-3 bg-blue-100 rounded-lg">
                    <i data-lucide="package" class="w-6 h-6 text-blue-600"></i>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Total Pesanan Hari Ini</p>
                    <p class="text-2xl font-bold text-gray-800"><?= $stats['today_total'] ?? 0 ?></p>
                </div>
            </div>
        </div>
    </div>

    <?php elseif ($role === 'kitchen' || $role === 'barista'): ?>
    <div class="grid grid-cols-1 md:grid-cols-1 gap-4 max-w-xs">
        <div class="bg-white border border-gray-200 rounded-xl shadow-sm p-5">
            <div class="flex items-center gap-3">
                <div class="p-3 bg-yellow-100 rounded-lg">
                    <i data-lucide="clock" class="w-6 h-6 text-yellow-600"></i>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Item Pending</p>
                    <p class="text-2xl font-bold text-gray-800"><?= $stats['pending_items'] ?? 0 ?></p>
                </div>
            </div>
        </div>
    </div>

    <?php elseif ($role === 'qc'): ?>
    <div class="grid grid-cols-1 md:grid-cols-1 gap-4 max-w-xs">
        <div class="bg-white border border-gray-200 rounded-xl shadow-sm p-5">
            <div class="flex items-center gap-3">
                <div class="p-3 bg-green-100 rounded-lg">
                    <i data-lucide="clipboard-check" class="w-6 h-6 text-green-600"></i>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Pesanan Siap</p>
                    <p class="text-2xl font-bold text-gray-800"><?= $stats['ready_orders'] ?? 0 ?></p>
                </div>
            </div>
        </div>
    </div>

    <?php else: ?>
    <div class="text-center py-20">
        <p class="text-gray-500">Dashboard untuk role <span class="font-semibold capitalize"><?= esc($role) ?></span> sedang dalam pengembangan.</p>
    </div>
    <?php endif; ?>
</div>

<script>
lucide.createIcons();
</script>
<?= $this->endSection() ?>
