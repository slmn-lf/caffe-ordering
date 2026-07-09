<?php
$formAction = $formAction ?? base_url('admin/tables');
$formMethod = $formMethod ?? 'post';
$submitLabel = $submitLabel ?? 'Simpan Table';
$form = $form ?? [
    'table_name' => '',
    'area_id'    => '',
    'is_active'  => '1',
];
$isEdit = $isEdit ?? false;
$areas = $areas ?? [];
?>

<form action="<?= esc($formAction) ?>" method="post" class="space-y-5">
    <?= csrf_field() ?>

    <?php if ($formMethod === 'put'): ?>
    <input type="hidden" name="_method" value="PUT">
    <?php endif; ?>

    <div>
        <label for="table_name" class="block text-sm font-medium text-gray-700 mb-1">Nama Meja</label>
        <input type="text" id="table_name" name="table_name" value="<?= esc($form['table_name'] ?? '') ?>"
            class="w-full rounded-xl border <?= isset($validation) && $validation->hasError('table_name') ? 'border-red-300 focus:border-red-500 focus:ring-red-100' : 'border-gray-300 focus:border-indigo-500 focus:ring-indigo-100' ?> px-4 py-2.5 focus:outline-none focus:ring-2"
            placeholder="Contoh: Meja 1, VIP 1">
        <?php if (isset($validation) && $validation->hasError('table_name')): ?>
        <p class="mt-1 text-sm text-red-600"><?= esc($validation->getError('table_name')) ?></p>
        <?php endif; ?>
    </div>

    <div>
        <label for="area_id" class="block text-sm font-medium text-gray-700 mb-1">Area</label>
        <select id="area_id" name="area_id"
            class="w-full rounded-xl border <?= isset($validation) && $validation->hasError('area_id') ? 'border-red-300 focus:border-red-500 focus:ring-red-100' : 'border-gray-300 focus:border-indigo-500 focus:ring-indigo-100' ?> px-4 py-2.5 focus:outline-none focus:ring-2">
            <option value="">-- Pilih Area --</option>
            <?php foreach ($areas as $area): ?>
            <option value="<?= esc($area->id) ?>" <?= ($form['area_id'] ?? '') == $area->id ? 'selected' : '' ?>>
                <?= esc($area->name) ?>
            </option>
            <?php endforeach; ?>
        </select>
        <?php if (isset($validation) && $validation->hasError('area_id')): ?>
        <p class="mt-1 text-sm text-red-600"><?= esc($validation->getError('area_id')) ?></p>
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
        <a href="<?= base_url('admin/tables') ?>"
            class="rounded-xl border border-gray-300 px-4 py-2.5 text-sm font-medium text-gray-700 hover:bg-gray-50">Batal</a>
        <button type="submit"
            class="rounded-xl bg-indigo-600 px-5 py-2.5 text-sm font-medium text-white hover:bg-indigo-700"><?= esc($submitLabel) ?></button>
    </div>
</form>
