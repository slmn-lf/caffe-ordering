<?= $this->extend('Layouts/dashboard') ?>

<?= $this->section('title') ?><?= esc($pageTitle ?? 'Edit Menu') ?><?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="max-w-3xl mx-auto">
    <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6">
        <div class="mb-6">
            <h2 class="text-2xl font-bold text-gray-800">Edit Menu</h2>
            <p class="text-sm text-gray-500">Perbarui data menu.</p>
        </div>
        <?= view('Admin/Menus/_form') ?>
    </div>
</div>
<?= $this->endSection() ?>
