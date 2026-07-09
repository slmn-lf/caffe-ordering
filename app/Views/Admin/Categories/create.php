<?= $this->extend('Layouts/dashboard') ?>

<?= $this->section('title') ?><?= esc($pageTitle ?? 'Create Category') ?><?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="max-w-3xl mx-auto">
    <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6">
        <div class="mb-6">
            <h2 class="text-2xl font-bold text-gray-800">Create Category</h2>
            <p class="text-sm text-gray-500">Tambahkan kategori menu baru.</p>
        </div>
        <?= view('Admin/Categories/_form') ?>
    </div>
</div>
<?= $this->endSection() ?>
