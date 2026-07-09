<?= $this->extend('Layouts/auth') ?>

<?= $this->section('title') ?>Login<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="text-center mb-8">
    <h1 class="text-3xl font-bold text-neutral-800 mb-2">Welcome Back</h1>
    <p class="text-sm text-neutral-800">Silakan login untuk melanjutkan</p>
</div>

<?php if ($msg = session()->getFlashdata('error')): ?>
<?= view('Component/alert', ['type' => 'error', 'message' => $msg]) ?>
<?php elseif ($msg = session()->getFlashdata('success')): ?>
<?= view('Component/alert', ['type' => 'success', 'message' => $msg]) ?>
<?php endif; ?>

<form action="<?= base_url('login') ?>" method="post">
    <?= csrf_field() ?>

    <div class="mb-5">
        <label for="email" class="block text-sm font-semibold text-gray-700 mb-1.5">Email</label>
        <input type="email" id="email" name="email" placeholder="Masukkan email" value="<?= old('email') ?>" required
            class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl text-sm outline-none transition-all duration-200
                      focus:border-indigo-400 focus:ring-4 focus:ring-indigo-100">
    </div>

    <div class="mb-5">
        <label for="password" class="block text-sm font-semibold text-gray-700 mb-1.5">Password</label>
        <input type="password" id="password" name="password" placeholder="Masukkan password" required class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl text-sm outline-none transition-all duration-200
                      focus:border-indigo-400 focus:ring-4 focus:ring-indigo-100">
    </div>

    <button type="submit" class="w-full py-3 bg-neutral-800 text-white font-semibold rounded-xl text-base
                   transition-opacity duration-200 hover:opacity-90 active:scale-[0.98]">
        Login
    </button>
</form>


<?= $this->endSection() ?>