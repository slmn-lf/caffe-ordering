<?php
$formAction = $formAction ?? base_url('admin/option-groups');
$formMethod = $formMethod ?? 'post';
$submitLabel = $submitLabel ?? 'Simpan Opsi';
$form = $form ?? [
    'name'        => '',
    'type'        => 'select',
    'is_required' => '0',
    'sort_order'  => '0',
    'is_active'   => '1',
    'values'      => [],
];
$isEdit = $isEdit ?? false;
?>

<form action="<?= esc($formAction) ?>" method="post" class="space-y-5">
    <?= csrf_field() ?>

    <?php if ($formMethod === 'put'): ?>
    <input type="hidden" name="_method" value="PUT">
    <?php endif; ?>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
        <div>
            <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Nama Opsi</label>
            <input type="text" id="name" name="name" value="<?= esc($form['name'] ?? '') ?>"
                class="w-full rounded-xl border <?= isset($validation) && $validation->hasError('name') ? 'border-red-300 focus:border-red-500 focus:ring-red-100' : 'border-gray-300 focus:border-indigo-500 focus:ring-indigo-100' ?> px-4 py-2.5 focus:outline-none focus:ring-2"
                placeholder="Contoh: Beans, Ice Level, Sugar Level">
            <?php if (isset($validation) && $validation->hasError('name')): ?>
            <p class="mt-1 text-sm text-red-600"><?= esc($validation->getError('name')) ?></p>
            <?php endif; ?>
        </div>

        <div>
            <label for="type" class="block text-sm font-medium text-gray-700 mb-1">Tipe</label>
            <select id="type" name="type"
                class="w-full rounded-xl border border-gray-300 px-4 py-2.5 focus:outline-none focus:ring-2 focus:border-indigo-500 focus:ring-indigo-100">
                <option value="select" <?= ($form['type'] ?? 'select') === 'select' ? 'selected' : '' ?>>Pilih Satu (Select)</option>
                <option value="checkbox" <?= ($form['type'] ?? 'select') === 'checkbox' ? 'selected' : '' ?>>Checkbox (Ya/Tidak)</option>
            </select>
            <p class="mt-1 text-xs text-gray-400">Select: pelanggan pilih satu dari beberapa nilai. Checkbox: toggle on/off tanpa nilai.</p>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
        <div>
            <label for="sort_order" class="block text-sm font-medium text-gray-700 mb-1">Urutan</label>
            <input type="number" id="sort_order" name="sort_order" value="<?= esc($form['sort_order'] ?? '0') ?>"
                class="w-full rounded-xl border border-gray-300 px-4 py-2.5 focus:outline-none focus:ring-2 focus:border-indigo-500 focus:ring-indigo-100"
                placeholder="0">
        </div>

        <div class="flex items-center gap-6 pt-6">
            <label class="inline-flex items-center gap-2 cursor-pointer">
                <input type="checkbox" name="is_required" value="1" <?= ($form['is_required'] ?? '0') === '1' ? 'checked' : '' ?> class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-100">
                <span class="text-sm font-medium text-gray-700">Wajib dipilih</span>
            </label>

            <label class="inline-flex items-center gap-2 cursor-pointer">
                <input type="checkbox" name="is_active" value="1" <?= ($form['is_active'] ?? '1') === '1' ? 'checked' : '' ?> class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-100">
                <span class="text-sm font-medium text-gray-700">Aktif</span>
            </label>
        </div>
    </div>

    <div class="border-t border-gray-200 pt-5">
        <div class="flex items-center justify-between mb-3">
            <label class="block text-sm font-medium text-gray-700">Nilai Opsi</label>
            <p class="text-xs text-gray-400" id="valuesHint">Hanya untuk tipe Select</p>
        </div>

        <div class="overflow-hidden rounded-xl border border-gray-200">
            <table class="min-w-full divide-y divide-gray-200" id="valuesTable">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-2.5 text-left text-xs font-semibold uppercase tracking-wide text-gray-500 w-1/2">Label</th>
                        <th class="px-4 py-2.5 text-left text-xs font-semibold uppercase tracking-wide text-gray-500 w-24">Tambah Harga</th>
                        <th class="px-4 py-2.5 text-left text-xs font-semibold uppercase tracking-wide text-gray-500 w-20">Urutan</th>
                        <th class="px-4 py-2.5 text-center text-xs font-semibold uppercase tracking-wide text-gray-500 w-16">Default</th>
                        <th class="px-4 py-2.5 text-center text-xs font-semibold uppercase tracking-wide text-gray-500 w-16"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 bg-white" id="valuesBody">
                    <?php if (!empty($form['values'])): ?>
                        <?php foreach ($form['values'] as $i => $val): ?>
                        <tr class="value-row">
                            <td class="px-4 py-2">
                                <input type="text" name="values[label][]" value="<?= esc($val['label'] ?? '') ?>"
                                    class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:border-indigo-500 focus:ring-indigo-100"
                                    placeholder="Contoh: Single Origin">
                            </td>
                            <td class="px-4 py-2">
                                <input type="number" name="values[price_modifier][]" value="<?= esc($val['price_modifier'] ?? '0') ?>"
                                    class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:border-indigo-500 focus:ring-indigo-100"
                                    placeholder="0">
                            </td>
                            <td class="px-4 py-2">
                                <input type="number" name="values[sort_order][]" value="<?= esc($val['sort_order'] ?? '0') ?>"
                                    class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:border-indigo-500 focus:ring-indigo-100"
                                    placeholder="0">
                            </td>
                            <td class="px-4 py-2 text-center">
                                <input type="radio" name="values[is_default]" value="1" data-row="<?= $i ?>" <?= ($val['is_default'] ?? '0') === '1' ? 'checked' : '' ?>
                                    class="rounded-full border-gray-300 text-indigo-600 focus:ring-indigo-100">
                            </td>
                            <td class="px-4 py-2 text-center">
                                <button type="button" onclick="this.closest('tr').remove()"
                                    class="text-red-400 hover:text-red-600 p-1 rounded-lg hover:bg-red-50">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18"/><path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/><path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"/></svg>
                                </button>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr class="value-row">
                            <td class="px-4 py-2">
                                <input type="text" name="values[label][]" value=""
                                    class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:border-indigo-500 focus:ring-indigo-100"
                                    placeholder="Contoh: Single Origin">
                            </td>
                            <td class="px-4 py-2">
                                <input type="number" name="values[price_modifier][]" value="0"
                                    class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:border-indigo-500 focus:ring-indigo-100"
                                    placeholder="0">
                            </td>
                            <td class="px-4 py-2">
                                <input type="number" name="values[sort_order][]" value="0"
                                    class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:border-indigo-500 focus:ring-indigo-100"
                                    placeholder="0">
                            </td>
                            <td class="px-4 py-2 text-center">
                                <input type="radio" name="values[is_default]" value="1" data-row="0"
                                    class="rounded-full border-gray-300 text-indigo-600 focus:ring-indigo-100">
                            </td>
                            <td class="px-4 py-2 text-center">
                                <button type="button" onclick="this.closest('tr').remove()"
                                    class="text-red-400 hover:text-red-600 p-1 rounded-lg hover:bg-red-50">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18"/><path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/><path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"/></svg>
                                </button>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <button type="button" onclick="addValueRow()"
            class="mt-3 inline-flex items-center gap-1.5 rounded-xl border border-dashed border-gray-300 px-4 py-2 text-sm font-medium text-gray-600 hover:border-indigo-300 hover:text-indigo-600 hover:bg-indigo-50">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="M12 5v14"/></svg>
            Tambah Nilai
        </button>
    </div>

    <div class="flex items-center justify-end gap-3 pt-2">
        <a href="<?= base_url('admin/option-groups') ?>"
            class="rounded-xl border border-gray-300 px-4 py-2.5 text-sm font-medium text-gray-700 hover:bg-gray-50">Batal</a>
        <button type="submit"
            class="rounded-xl bg-indigo-600 px-5 py-2.5 text-sm font-medium text-white hover:bg-indigo-700"><?= esc($submitLabel) ?></button>
    </div>
</form>

<script>
function addValueRow() {
    const tbody = document.getElementById('valuesBody');
    const rows = tbody.querySelectorAll('.value-row');
    const rowIndex = rows.length;

    const tr = document.createElement('tr');
    tr.className = 'value-row';
    tr.innerHTML = `
        <td class="px-4 py-2">
            <input type="text" name="values[label][]" value=""
                class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:border-indigo-500 focus:ring-indigo-100"
                placeholder="Contoh: Single Origin">
        </td>
        <td class="px-4 py-2">
            <input type="number" name="values[price_modifier][]" value="0"
                class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:border-indigo-500 focus:ring-indigo-100"
                placeholder="0">
        </td>
        <td class="px-4 py-2">
            <input type="number" name="values[sort_order][]" value="${rowIndex}"
                class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:border-indigo-500 focus:ring-indigo-100"
                placeholder="0">
        </td>
        <td class="px-4 py-2 text-center">
            <input type="radio" name="values[is_default]" value="1" data-row="${rowIndex}"
                class="rounded-full border-gray-300 text-indigo-600 focus:ring-indigo-100">
        </td>
        <td class="px-4 py-2 text-center">
            <button type="button" onclick="this.closest('tr').remove()"
                class="text-red-400 hover:text-red-600 p-1 rounded-lg hover:bg-red-50">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18"/><path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/><path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"/></svg>
            </button>
        </td>
    `;
    tbody.appendChild(tr);
}

document.getElementById('type')?.addEventListener('change', function() {
    const isCheckbox = this.value === 'checkbox';
    document.getElementById('valuesTable').style.opacity = isCheckbox ? '0.4' : '1';
    document.getElementById('valuesTable').querySelectorAll('input').forEach(el => el.disabled = isCheckbox);
    document.getElementById('valuesHint').textContent = isCheckbox
        ? 'Checkbox tidak memerlukan nilai — cukup on/off.'
        : 'Hanya untuk tipe Select';
});

document.addEventListener('DOMContentLoaded', function() {
    const typeEl = document.getElementById('type');
    if (typeEl) typeEl.dispatchEvent(new Event('change'));
});
</script>
