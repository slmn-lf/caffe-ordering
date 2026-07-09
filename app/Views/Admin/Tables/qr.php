<?= $this->extend('Layouts/dashboard') ?>

<?= $this->section('title') ?><?= esc($pageTitle ?? 'QR Code') ?><?= $this->endSection() ?>

<?= $this->section('styles') ?>
<style>
@media print {
    nav, #sidebar, #sidebar-backdrop, .no-print, .print-back-link { display: none !important; }
    body { background: white !important; }
    .print-card { box-shadow: none !important; border: 1px solid #e5e7eb !important; }
    .print-area { break-inside: avoid; }
    @page { margin: 1cm; }
}
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="max-w-lg mx-auto">
    <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-8 print-card">
        <div class="text-center print-area">
            <h2 class="text-xl font-bold text-gray-800 mb-1"><?= esc($table->table_name) ?></h2>
            <p class="text-sm text-gray-500 mb-6">Area: <?= esc($table->area_name) ?></p>

            <div class="flex justify-center mb-6 p-4 bg-white rounded-2xl border border-gray-100 inline-block mx-auto">
                <?= $qrSvg ?>
            </div>

            <div class="flex items-center gap-2 no-print">
                <input type="text" value="<?= esc($url) ?>" readonly id="qrUrl"
                    class="flex-1 rounded-xl border border-gray-300 px-4 py-2.5 text-sm text-gray-600 bg-gray-50 font-mono">
                <button onclick="copyUrl()"
                    class="rounded-xl bg-indigo-600 px-4 py-2.5 text-sm font-medium text-white hover:bg-indigo-700 shrink-0">
                    Copy
                </button>
            </div>
        </div>
    </div>

    <div class="flex items-center justify-between mt-4 no-print">
        <a href="<?= base_url('admin/tables') ?>" class="text-sm text-indigo-600 hover:text-indigo-700">&larr; Kembali ke Tables</a>
        <div class="flex gap-2">
            <a href="<?= base_url('admin/tables/' . $table->id . '/qr/download') ?>"
                class="rounded-xl bg-indigo-600 px-4 py-2.5 text-sm font-medium text-white hover:bg-indigo-700 inline-flex items-center gap-1.5">
                <i data-lucide="download" class="w-4 h-4"></i> Download PNG
            </a>
            <button onclick="window.print()"
                class="rounded-xl border border-gray-300 px-4 py-2.5 text-sm font-medium text-gray-700 hover:bg-gray-50 inline-flex items-center gap-1.5">
                <i data-lucide="printer" class="w-4 h-4"></i> Print
            </button>
        </div>
    </div>
</div>

<script>
function copyUrl() {
    const input = document.getElementById('qrUrl');
    input.select();
    input.setSelectionRange(0, 99999);
    navigator.clipboard.writeText(input.value).then(() => {
        const btn = event.target;
        const original = btn.textContent;
        btn.textContent = 'Copied!';
        setTimeout(() => btn.textContent = original, 2000);
    }).catch(() => {
        alert('URL berhasil disalin!');
    });
}
</script>
<?= $this->endSection() ?>
