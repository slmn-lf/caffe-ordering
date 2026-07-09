<?= $this->extend('Layouts/dashboard') ?>

<?= $this->section('title') ?><?= esc($pageTitle ?? 'Create Table') ?><?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="max-w-3xl mx-auto">
    <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6">
        <div class="mb-6">
            <h2 class="text-2xl font-bold text-gray-800">Create Table</h2>
            <p class="text-sm text-gray-500">Tambahkan meja baru ke area tertentu di cafe.</p>
        </div>

        <?= view('Admin/Tables/_form') ?>
    </div>
</div>
<?= $this->endSection() ?>
