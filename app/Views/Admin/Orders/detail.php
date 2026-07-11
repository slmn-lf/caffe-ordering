<?= $this->extend('Layouts/dashboard') ?>

<?= $this->section('content') ?>
<a href="<?= base_url('admin/orders') ?>" class="inline-flex items-center gap-1 text-sm text-gray-500 hover:text-gray-700 mb-4">
    <i data-lucide="arrow-left" class="w-4 h-4"></i>
    Kembali
</a>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="lg:col-span-2 space-y-4">
        <div class="bg-white border border-gray-200 rounded-xl shadow-sm p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Item Pesanan</h3>
            <div class="space-y-3">
                <?php foreach ($items as $item): ?>
                <div class="flex items-center justify-between border-b border-gray-100 pb-3 last:border-0 last:pb-0">
                    <div class="flex items-center gap-3 min-w-0 flex-1">
                        <span class="font-bold text-gray-800"><?= (int) $item->quantity ?>x</span>
                        <span class="text-gray-700"><?= esc($item->menu_name) ?></span>
                        <?php if (!empty($item->options)): ?>
                        <div class="flex flex-wrap gap-1">
                            <?php foreach ($item->options as $opt): ?>
                            <span class="text-xs font-medium px-1.5 py-0.5 rounded-full bg-gray-100 text-gray-500"><?= esc($opt->label) ?></span>
                            <?php endforeach; ?>
                        </div>
                        <?php endif; ?>
                    </div>
                    <div class="text-right shrink-0 ml-4">
                        <span class="text-sm text-gray-500">Rp <?= number_format($item->total_price, 0, ',', '.') ?></span>
                        <span class="text-xs font-medium px-2 py-0.5 rounded-full ml-2 <?= $item->item_status === 'selesai' ? 'bg-green-100 text-green-700' : ($item->item_status === 'diproses' ? 'bg-blue-100 text-blue-700' : 'bg-yellow-100 text-yellow-700') ?>">
                            <?= ucfirst($item->item_status) ?>
                        </span>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

    <div class="space-y-4">
        <div class="bg-white border border-gray-200 rounded-xl shadow-sm p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Info Pesanan</h3>
            <dl class="space-y-3 text-sm">
                <div class="flex justify-between">
                    <dt class="text-gray-500">ID</dt>
                    <dd class="text-gray-800 font-medium">#<?= $order->id ?></dd>
                </div>
                <div class="flex justify-between">
                    <dt class="text-gray-500">Pemesan</dt>
                    <dd class="text-gray-800"><?= esc($order->customer_name ?: '-') ?></dd>
                </div>
                <div class="flex justify-between">
                    <dt class="text-gray-500">Pager</dt>
                    <dd class="text-gray-800"><?= esc($order->pager_number ?: '-') ?></dd>
                </div>
                <div class="flex justify-between">
                    <dt class="text-gray-500">Via</dt>
                    <dd class="text-gray-800 capitalize"><?= esc($order->order_via) ?></dd>
                </div>
                <div class="flex justify-between">
                    <dt class="text-gray-500">Status</dt>
                    <dd>
                        <span class="text-xs font-medium px-2 py-0.5 rounded-full <?= $order->order_status === 'completed' ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-600' ?>">
                            <?= $order->order_status === 'completed' ? 'Selesai' : 'Aktif' ?>
                        </span>
                    </dd>
                </div>
                <div class="flex justify-between">
                    <dt class="text-gray-500">Pembayaran</dt>
                    <dd>
                        <span class="text-xs font-medium px-2 py-0.5 rounded-full <?= $order->payment_status === 'paid' ? 'bg-green-100 text-green-700' : ($order->payment_status === 'pending' ? 'bg-yellow-100 text-yellow-700' : 'bg-red-100 text-red-700') ?>">
                            <?= ucfirst($order->payment_status) ?>
                        </span>
                    </dd>
                </div>
                <div class="flex justify-between">
                    <dt class="text-gray-500">Metode</dt>
                    <dd class="text-gray-800 capitalize"><?= esc($order->payment_method ?: '-') ?></dd>
                </div>
                <div class="flex justify-between border-t border-gray-100 pt-3">
                    <dt class="text-gray-800 font-semibold">Total</dt>
                    <dd class="text-gray-800 font-bold">Rp <?= number_format($order->total, 0, ',', '.') ?></dd>
                </div>
                <div class="flex justify-between">
                    <dt class="text-gray-500">Dibuat</dt>
                    <dd class="text-gray-400 text-xs"><?= date('d/m/Y H:i', strtotime($order->created_at)) ?></dd>
                </div>
            </dl>
        </div>
    </div>
</div>

<script>
lucide.createIcons();
</script>
<?= $this->endSection() ?>
