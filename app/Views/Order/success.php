<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title><?= esc($pageTitle) ?> - Caffe Ordering</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-50 min-h-screen font-sans antialiased flex flex-col">

    <div class="flex-1 flex flex-col items-center justify-center px-6 py-12">
        <div class="w-16 h-16 bg-green-100 rounded-2xl flex items-center justify-center mb-4">
            <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="#16a34a" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <polyline points="20 6 9 17 4 12"/>
            </svg>
        </div>

        <h1 class="text-xl font-bold text-gray-900 mb-1">Pesanan Berhasil!</h1>
        <p class="text-sm text-gray-500 mb-6 text-center">Pesanan kamu sedang diproses oleh tim dapur kami.</p>

        <?php if (!empty($order->customer_name)): ?>
        <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-4 w-full max-w-sm mb-4">
            <div class="flex items-center justify-between text-sm">
                <span class="text-gray-500">Nama Pemesan</span>
                <span class="font-semibold text-gray-800"><?= esc($order->customer_name) ?></span>
            </div>
            <div class="flex items-center justify-between text-sm mt-2">
                <span class="text-gray-500">Metode Bayar</span>
                <span class="font-semibold text-gray-800">Tunai</span>
            </div>
        </div>
        <?php endif; ?>

        <?php if ($table): ?>
        <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-5 w-full max-w-sm mb-6">
            <div class="flex items-center justify-between mb-4">
                <span class="text-sm font-semibold text-gray-800"><?= esc($table->table_name) ?></span>
                <span class="text-xs text-gray-400">#<?= esc($order->token) ?></span>
            </div>

            <div class="space-y-3">
                <?php foreach ($items as $item): ?>
                <div class="flex items-center justify-between">
                    <div class="min-w-0 flex-1">
                        <p class="text-sm font-medium text-gray-800"><?= esc($item->menu_name) ?>
                            <span class="text-xs text-gray-400">×<?= $item->quantity ?></span>
                        </p>
                        <?php if (!empty($item->options)): ?>
                        <div class="flex flex-wrap gap-1 mt-1">
                            <?php foreach ($item->options as $opt): ?>
                            <span class="inline-flex items-center rounded-full bg-gray-100 px-2 py-0.5 text-[10px] font-medium text-gray-600">
                                <?= esc($opt->label) ?>
                                <?php if ($opt->price_modifier > 0): ?>
                                +Rp<?= number_format($opt->price_modifier, 0, ',', '.') ?>
                                <?php endif; ?>
                            </span>
                            <?php endforeach; ?>
                        </div>
                        <?php endif; ?>
                    </div>
                    <span class="text-sm font-semibold text-gray-800 shrink-0 ml-3">Rp<?= number_format($item->total_price, 0, ',', '.') ?></span>
                </div>
                <?php endforeach; ?>
            </div>

            <div class="border-t border-gray-100 mt-4 pt-4 flex items-center justify-between">
                <span class="text-sm font-semibold text-gray-800">Total</span>
                <span class="text-lg font-bold text-indigo-600">Rp<?= number_format($order->total, 0, ',', '.') ?></span>
            </div>
        </div>

        <p class="text-xs text-gray-400 text-center mb-6">Pesananmu sedang disiapkan. Kami akan memberitahu kamu saat pesanan sudah siap.</p>

        <a href="<?= base_url('order/' . $table->token) ?>"
            class="inline-flex items-center justify-center w-full max-w-sm rounded-xl bg-indigo-600 py-3 text-sm font-bold text-white hover:bg-indigo-700 transition-colors">
            Kembali ke Menu
        </a>
        <?php endif; ?>
    </div>

</body>
</html>