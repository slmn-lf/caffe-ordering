<?php
$formAction = $formAction ?? base_url('admin/areas');
$formMethod = $formMethod ?? 'post';
$submitLabel = $submitLabel ?? 'Simpan Area';
$form = $form ?? [
    'name'      => '',
    'is_active' => '1',
];
$isEdit = $isEdit ?? false;
?>

<form action="<?= esc($formAction) ?>" method="post" class="space-y-5">
    <?= csrf_field() ?>

    <?php if ($formMethod === 'put'): ?>
    <input type="hidden" name="_method" value="PUT">
    <?php endif; ?>

    <div>
        <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Nama Area</label>
        <input type="text" id="name" name="name" value="<?= esc($form['name'] ?? '') ?>"
            class="w-full rounded-xl border <?= isset($validation) && $validation->hasError('name') ? 'border-red-300 focus:border-red-500 focus:ring-red-100' : 'border-gray-300 focus:border-indigo-500 focus:ring-indigo-100' ?> px-4 py-2.5 focus:outline-none focus:ring-2"
            placeholder="Contoh: Indoor, Outdoor, VIP Room">
        <?php if (isset($validation) && $validation->hasError('name')): ?>
        <p class="mt-1 text-sm text-red-600"><?= esc($validation->getError('name')) ?></p>
        <?php endif; ?>
    </div>

    <div>
        <label for="is_active" class="block text-sm font-medium text-gray-700 mb-1">Status</label>
        <select id="is_active" name="is_active"
            class="w-full rounded-xl border <?= isset($validation) && $validation->hasError('is_active') ? 'border-red-300 focus:border-red-500 focus:ring-red-100' : 'border-gray-300 focus:border-indigo-500 focus:ring-indigo-100' ?> px-4 py-2.5 focus:outline-none focus:ring-2">
            <option value="1" <?= ($form['is_active'] ?? '1') === '1' ? 'selected' : '' ?>>Aktif</option>
            <option value="0" <?= ($form['is_active'] ?? '1') === '0' ? 'selected' : '' ?>>Nonaktif</option>
        </select>
        <?php if (isset($validation) && $validation->hasError('is_active')): ?>
        <p class="mt-1 text-sm text-red-600"><?= esc($validation->getError('is_active')) ?></p>
        <?php endif; ?>
    </div>

    <div class="flex items-center justify-end gap-3 pt-2">
        <a href="<?= base_url('admin/areas') ?>"
            class="rounded-xl border border-gray-300 px-4 py-2.5 text-sm font-medium text-gray-700 hover:bg-gray-50">Batal</a>
        <button type="submit"
            class="rounded-xl bg-indigo-600 px-5 py-2.5 text-sm font-medium text-white hover:bg-indigo-700"><?= esc($submitLabel) ?></button>
    </div>
</form>
