<?= $this->extend('Layouts/dashboard') ?>

<?= $this->section('title') ?><?= esc($pageTitle ?? 'Tambah Opsi Menu') ?><?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="max-w-4xl mx-auto">
    <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6">
        <div class="mb-6">
            <h2 class="text-2xl font-bold text-gray-800">Tambah Opsi Menu</h2>
            <p class="text-sm text-gray-500">Buat grup opsi baru untuk kustomisasi pesanan.</p>
        </div>
        <?= view('Admin/OptionGroups/_form') ?>
    </div>
</div>
<?= $this->endSection() ?>
