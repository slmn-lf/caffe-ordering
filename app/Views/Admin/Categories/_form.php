<?php
$formAction = $formAction ?? base_url('admin/categories');
$formMethod = $formMethod ?? 'post';
$submitLabel = $submitLabel ?? 'Simpan Category';
$form = $form ?? [
    'name' => '',
    'type' => 'makanan',
];
$isEdit = $isEdit ?? false;
?>

<form action="<?= esc($formAction) ?>" method="post" class="space-y-5">
    <?= csrf_field() ?>

    <?php if ($formMethod === 'put'): ?>
    <input type="hidden" name="_method" value="PUT">
    <?php endif; ?>

    <div>
        <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Nama Kategori</label>
        <input type="text" id="name" name="name" value="<?= esc($form['name'] ?? '') ?>"
            class="w-full rounded-xl border <?= isset($validation) && $validation->hasError('name') ? 'border-red-300 focus:border-red-500 focus:ring-red-100' : 'border-gray-300 focus:border-indigo-500 focus:ring-indigo-100' ?> px-4 py-2.5 focus:outline-none focus:ring-2"
            placeholder="Contoh: Coffee, Snacks">
        <?php if (isset($validation) && $validation->hasError('name')): ?>
        <p class="mt-1 text-sm text-red-600"><?= esc($validation->getError('name')) ?></p>
        <?php endif; ?>
    </div>

    <div>
        <label for="type" class="block text-sm font-medium text-gray-700 mb-1">Tipe</label>
        <select id="type" name="type"
            class="w-full rounded-xl border <?= isset($validation) && $validation->hasError('type') ? 'border-red-300 focus:border-red-500 focus:ring-red-100' : 'border-gray-300 focus:border-indigo-500 focus:ring-indigo-100' ?> px-4 py-2.5 focus:outline-none focus:ring-2">
            <option value="makanan" <?= ($form['type'] ?? 'makanan') === 'makanan' ? 'selected' : '' ?>>Makanan</option>
            <option value="minuman" <?= ($form['type'] ?? 'makanan') === 'minuman' ? 'selected' : '' ?>>Minuman</option>
        </select>
        <?php if (isset($validation) && $validation->hasError('type')): ?>
        <p class="mt-1 text-sm text-red-600"><?= esc($validation->getError('type')) ?></p>
        <?php endif; ?>
    </div>

    <div class="flex items-center justify-end gap-3 pt-2">
        <a href="<?= base_url('admin/categories') ?>"
            class="rounded-xl border border-gray-300 px-4 py-2.5 text-sm font-medium text-gray-700 hover:bg-gray-50">Batal</a>
        <button type="submit"
            class="rounded-xl bg-indigo-600 px-5 py-2.5 text-sm font-medium text-white hover:bg-indigo-700"><?= esc($submitLabel) ?></button>
    </div>
</form>
