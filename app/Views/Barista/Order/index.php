<?= $this->extend('Layouts/dashboard') ?>

<?= $this->section('content') ?>
<div class="flex items-center justify-end mb-3">
    <a href="<?= base_url('barista/orders?display=1') ?>" target="_blank"
       class="inline-flex items-center gap-1.5 px-3 py-1.5 text-sm font-medium text-gray-600 bg-white border border-gray-200 rounded-lg hover:bg-gray-50 hover:text-gray-800 transition-colors shadow-sm">
        <i data-lucide="external-link" class="w-4 h-4"></i>
        Fullscreen
    </a>
</div>
<div class="flex gap-6 h-[calc(100vh-10rem)]">

    <!-- Pesanan Baru -->
    <div class="flex-1 flex flex-col overflow-hidden">
        <div class="flex items-center gap-2 mb-4 shrink-0">
            <span class="w-3 h-3 rounded-full bg-yellow-400 inline-block"></span>
            <h2 class="text-lg font-semibold text-yellow-700">Pesanan Baru</h2>
            <span class="text-xs font-medium px-2 py-0.5 rounded-full bg-yellow-100 text-yellow-800">
                <?= array_sum(array_map(fn($g) => count($g['items']), $pending)) ?> item
            </span>
        </div>
        <div class="flex-1 overflow-y-auto space-y-3 pr-1">
            <?php if (empty($pending)): ?>
            <div class="flex flex-col items-center justify-center h-full text-gray-400">
                <i data-lucide="coffee" class="w-12 h-12 mb-2"></i>
                <p class="text-lg">Belum ada pesanan baru</p>
            </div>
            <?php else: ?>
            <?php foreach ($pending as $group): ?>
            <div class="bg-white border border-gray-200 rounded-xl shadow-sm p-4">
                <div class="flex items-center justify-between mb-2">
                    <div class="flex items-center gap-2">
                        <span class="text-lg font-bold text-indigo-700">#<?= esc($group['pager_number'] ?: '-') ?></span>
                        <span class="text-xs font-medium px-2 py-0.5 rounded-full bg-gray-100 text-gray-600"><?= esc($group['customer_name'] ?: '-') ?></span>
                    </div>
                    <span class="text-xs text-gray-400 font-mono">
                        <?php
                        $created = $group['items'][0]->created_at ?? '';
                        if ($created) {
                            $diff = time() - strtotime($created);
                            if ($diff < 60) echo $diff . ' detik';
                            elseif ($diff < 3600) echo floor($diff / 60) . ' menit';
                            else echo floor($diff / 3600) . ' jam';
                        }
                        ?>
                    </span>
                </div>
                <div class="space-y-1.5">
                    <?php foreach ($group['items'] as $item): ?>
                    <div class="flex items-center justify-between" data-item-id="<?= $item->id ?>">
                        <div class="flex items-center gap-2 min-w-0 flex-1">
                            <span class="font-bold text-gray-800"><?= (int) $item->quantity ?>x</span>
                            <span class="text-gray-700 truncate"><?= esc($item->menu_name) ?></span>
                            <?php if (!empty($item->options)): ?>
                            <div class="flex flex-wrap gap-1">
                                <?php foreach ($item->options as $opt): ?>
                                <span class="text-xs font-medium px-1.5 py-0.5 rounded-full bg-gray-100 text-gray-500"><?= esc($opt->label) ?></span>
                                <?php endforeach; ?>
                            </div>
                            <?php endif; ?>
                        </div>
                        <button onclick="prosesItem(<?= $item->id ?>, this)"
                            class="shrink-0 ml-2 px-4 py-1.5 rounded-lg text-sm font-bold text-white bg-indigo-600 hover:bg-indigo-700 transition-colors whitespace-nowrap">
                            Proses
                        </button>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>

    <!-- Sedang Diproses -->
    <div class="w-px bg-gray-200 shrink-0"></div>

    <div class="flex-1 flex flex-col overflow-hidden">
        <div class="flex items-center gap-2 mb-4 shrink-0">
            <span class="w-3 h-3 rounded-full bg-blue-400 inline-block"></span>
            <h2 class="text-lg font-semibold text-blue-700">Sedang Diproses</h2>
            <span class="text-xs font-medium px-2 py-0.5 rounded-full bg-blue-100 text-blue-800">
                <?= array_sum(array_map(fn($g) => count($g['items']), $diproses)) ?> item
            </span>
        </div>
        <div class="flex-1 overflow-y-auto space-y-3 pr-1">
            <?php if (empty($diproses)): ?>
            <div class="flex flex-col items-center justify-center h-full text-gray-400">
                <i data-lucide="cooking-pot" class="w-12 h-12 mb-2"></i>
                <p class="text-lg">Belum ada yang diproses</p>
            </div>
            <?php else: ?>
            <?php foreach ($diproses as $group): ?>
            <div class="bg-white border border-gray-200 rounded-xl shadow-sm p-4">
                <div class="flex items-center justify-between mb-2">
                    <div class="flex items-center gap-2">
                        <span class="text-lg font-bold text-indigo-700">#<?= esc($group['pager_number'] ?: '-') ?></span>
                        <span class="text-xs font-medium px-2 py-0.5 rounded-full bg-gray-100 text-gray-600"><?= esc($group['customer_name'] ?: '-') ?></span>
                    </div>
                    <span class="text-xs text-gray-400 font-mono">
                        <?php
                        $created = $group['items'][0]->created_at ?? '';
                        if ($created) {
                            $diff = time() - strtotime($created);
                            if ($diff < 60) echo $diff . ' detik';
                            elseif ($diff < 3600) echo floor($diff / 60) . ' menit';
                            else echo floor($diff / 3600) . ' jam';
                        }
                        ?>
                    </span>
                </div>
                <div class="space-y-1.5">
                    <?php foreach ($group['items'] as $item): ?>
                    <div class="flex items-center justify-between" data-item-id="<?= $item->id ?>">
                        <div class="flex items-center gap-2 min-w-0 flex-1">
                            <span class="font-bold text-gray-800"><?= (int) $item->quantity ?>x</span>
                            <span class="text-gray-700 truncate"><?= esc($item->menu_name) ?></span>
                            <?php if (!empty($item->options)): ?>
                            <div class="flex flex-wrap gap-1">
                                <?php foreach ($item->options as $opt): ?>
                                <span class="text-xs font-medium px-1.5 py-0.5 rounded-full bg-gray-100 text-gray-500"><?= esc($opt->label) ?></span>
                                <?php endforeach; ?>
                            </div>
                            <?php endif; ?>
                        </div>
                        <button onclick="selesaiItem(<?= $item->id ?>, this)"
                            class="shrink-0 ml-2 px-4 py-1.5 rounded-lg text-sm font-bold text-white bg-green-600 hover:bg-green-700 transition-colors whitespace-nowrap">
                            Selesai
                        </button>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>

</div>

<script>
lucide.createIcons();

async function prosesItem(itemId, btn) {
    btn.disabled = true;
    btn.textContent = '...';
    try {
        const res = await fetch('<?= base_url('barista/orders/proses/') ?>' + itemId, {
            method: 'POST',
            headers: { 'X-Requested-With': 'XMLHttpRequest' },
        });
        const result = await res.json();
        if (result.success) {
            const card = btn.closest('[data-item-id]');
            if (card) {
                card.style.transition = 'opacity 0.3s';
                card.style.opacity = '0';
                setTimeout(() => location.reload(), 300);
            }
        } else {
            alert(result.message);
            btn.disabled = false;
            btn.textContent = 'Proses';
        }
    } catch (e) {
        alert('Terjadi kesalahan.');
        btn.disabled = false;
        btn.textContent = 'Proses';
    }
}

async function selesaiItem(itemId, btn) {
    btn.disabled = true;
    btn.textContent = '...';
    try {
        const res = await fetch('<?= base_url('barista/orders/selesai/') ?>' + itemId, {
            method: 'POST',
            headers: { 'X-Requested-With': 'XMLHttpRequest' },
        });
        const result = await res.json();
        if (result.success) {
            const card = btn.closest('[data-item-id]');
            if (card) {
                card.style.transition = 'opacity 0.3s';
                card.style.opacity = '0';
                setTimeout(() => location.reload(), 300);
            }
        } else {
            alert(result.message);
            btn.disabled = false;
            btn.textContent = 'Selesai';
        }
    } catch (e) {
        alert('Terjadi kesalahan.');
        btn.disabled = false;
        btn.textContent = 'Selesai';
    }
}
</script>
<?= $this->endSection() ?>
