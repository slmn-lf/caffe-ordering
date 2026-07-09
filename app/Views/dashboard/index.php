<?= $this->extend('Layouts/dashboard') ?>

<?= $this->section('title') ?><?= esc($pageTitle ?? 'Dashboard') ?><?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="text-center py-20">
    <h2 class="text-2xl font-bold text-gray-800 mb-2">Selamat Datang, <?= esc($name ?? 'User') ?>!</h2>
    <p class="text-gray-500">Dashboard untuk role <span class="font-semibold capitalize"><?= esc($role ?? 'guest') ?></span> sedang dalam pengembangan.</p>
</div>
<?= $this->endSection() ?>
