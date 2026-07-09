<?php
$formAction = $formAction ?? base_url('admin/menus');
$formMethod = $formMethod ?? 'post';
$submitLabel = $submitLabel ?? 'Simpan Menu';
$form = $form ?? [
    'category_id' => '',
    'name'        => '',
    'price'       => '',
    'description' => '',
    'is_active'   => '1',
];
$isEdit = $isEdit ?? false;
$categories = $categories ?? [];
$menu = $menu ?? null;
$optionGroups = $optionGroups ?? [];
$selectedGroupIds = $selectedGroupIds ?? [];
?>

<form action="<?= esc($formAction) ?>" method="post" enctype="multipart/form-data" class="space-y-5">
    <?= csrf_field() ?>

    <?php if ($formMethod === 'put'): ?>
    <input type="hidden" name="_method" value="PUT">
    <?php endif; ?>

    <div>
        <label for="category_id" class="block text-sm font-medium text-gray-700 mb-1">Kategori</label>
        <select id="category_id" name="category_id"
            class="w-full rounded-xl border <?= isset($validation) && $validation->hasError('category_id') ? 'border-red-300 focus:border-red-500 focus:ring-red-100' : 'border-gray-300 focus:border-indigo-500 focus:ring-indigo-100' ?> px-4 py-2.5 focus:outline-none focus:ring-2">
            <option value="">-- Pilih Kategori --</option>
            <?php foreach ($categories as $cat): ?>
            <option value="<?= $cat->id ?>" <?= ($form['category_id'] ?? '') == $cat->id ? 'selected' : '' ?>>
                <?= esc($cat->name) ?> (<?= esc(ucfirst($cat->type)) ?>)
            </option>
            <?php endforeach; ?>
        </select>
        <?php if (isset($validation) && $validation->hasError('category_id')): ?>
        <p class="mt-1 text-sm text-red-600"><?= esc($validation->getError('category_id')) ?></p>
        <?php endif; ?>
    </div>

    <div>
        <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Nama Menu</label>
        <input type="text" id="name" name="name" value="<?= esc($form['name'] ?? '') ?>"
            class="w-full rounded-xl border <?= isset($validation) && $validation->hasError('name') ? 'border-red-300 focus:border-red-500 focus:ring-red-100' : 'border-gray-300 focus:border-indigo-500 focus:ring-indigo-100' ?> px-4 py-2.5 focus:outline-none focus:ring-2"
            placeholder="Contoh: Kopi Hitam, Nasi Goreng">
        <?php if (isset($validation) && $validation->hasError('name')): ?>
        <p class="mt-1 text-sm text-red-600"><?= esc($validation->getError('name')) ?></p>
        <?php endif; ?>
    </div>

    <div>
        <label for="price" class="block text-sm font-medium text-gray-700 mb-1">Harga (Rp)</label>
        <input type="number" id="price" name="price" value="<?= esc($form['price'] ?? '') ?>"
            class="w-full rounded-xl border <?= isset($validation) && $validation->hasError('price') ? 'border-red-300 focus:border-red-500 focus:ring-red-100' : 'border-gray-300 focus:border-indigo-500 focus:ring-indigo-100' ?> px-4 py-2.5 focus:outline-none focus:ring-2"
            placeholder="Contoh: 25000" min="1">
        <?php if (isset($validation) && $validation->hasError('price')): ?>
        <p class="mt-1 text-sm text-red-600"><?= esc($validation->getError('price')) ?></p>
        <?php endif; ?>
    </div>

    <div>
        <label for="description" class="block text-sm font-medium text-gray-700 mb-1">Deskripsi</label>
        <textarea id="description" name="description" rows="3"
            class="w-full rounded-xl border <?= isset($validation) && $validation->hasError('description') ? 'border-red-300 focus:border-red-500 focus:ring-red-100' : 'border-gray-300 focus:border-indigo-500 focus:ring-indigo-100' ?> px-4 py-2.5 focus:outline-none focus:ring-2"
            placeholder="Contoh: Kopi hitam pilihan dengan aroma khas..."><?= esc($form['description'] ?? '') ?></textarea>
        <?php if (isset($validation) && $validation->hasError('description')): ?>
        <p class="mt-1 text-sm text-red-600"><?= esc($validation->getError('description')) ?></p>
        <?php endif; ?>
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Gambar (min 1, maks 3)</label>
        <?php
        $editMenuImages = ($isEdit && $menu) ? json_decode($menu->images ?? 'null', true) : [];
        if (!is_array($editMenuImages)) $editMenuImages = [];
        if (!empty($editMenuImages)):
        ?>
        <div id="existingImages" class="flex flex-wrap gap-2 mb-3">
            <?php foreach ($editMenuImages as $img): ?>
                <?php if (file_exists(FCPATH . 'uploads/menus/' . $img)): ?>
                <div class="relative group existing-image-item">
                    <img src="<?= base_url('uploads/menus/' . $img) ?>" alt="<?= esc($menu->name) ?>" class="w-20 h-20 object-cover rounded-lg border border-gray-200">
                    <button type="button" onclick="removeExistingImage(this, '<?= esc($img) ?>')"
                        class="absolute -top-1.5 -right-1.5 w-5 h-5 flex items-center justify-center rounded-full bg-red-500 text-white text-xs font-bold opacity-0 group-hover:opacity-100 hover:bg-red-600 transition-opacity"
                        title="Hapus gambar ini">&times;</button>
                    <input type="hidden" name="removed_images[]" value="<?= esc($img) ?>" disabled>
                </div>
                <?php endif; ?>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
        <input type="file" id="images" name="images[]" accept="image/jpeg,image/png,image/webp" multiple
            class="w-full rounded-xl border border-gray-300 px-4 py-2.5 text-sm file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-medium file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
        <p class="mt-1 text-xs text-gray-400"><?= $isEdit ? 'Klik X untuk hapus gambar. Upload untuk menambah.' : 'Upload 1-3 gambar.' ?> Format: JPG, PNG, WEBP. Maks 2MB per file.</p>
        <div id="imagePreview" class="grid grid-cols-3 gap-3 mt-3 hidden"></div>
        <p id="imageError" class="mt-2 text-sm text-red-600 hidden"></p>
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700 mb-2">Opsi Kustom</label>
        <div class="grid grid-cols-2 md:grid-cols-3 gap-2">
            <?php if (!empty($optionGroups)): ?>
                <?php foreach ($optionGroups as $og): ?>
                <label class="inline-flex items-center gap-2 px-3 py-2 rounded-lg border <?= in_array($og->id, $selectedGroupIds) ? 'border-indigo-300 bg-indigo-50' : 'border-gray-200 hover:border-gray-300' ?> cursor-pointer transition-colors">
                    <input type="checkbox" name="option_groups[]" value="<?= $og->id ?>"
                        <?= in_array($og->id, $selectedGroupIds) ? 'checked' : '' ?>
                        class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-100">
                    <div>
                        <span class="text-sm font-medium text-gray-700"><?= esc($og->name) ?></span>
                        <?php if ($og->is_required): ?>
                        <span class="text-xs text-red-500 ml-1">wajib</span>
                        <?php endif; ?>
                        <span class="text-xs text-gray-400 block"><?= $og->type === 'select' ? 'Pilih satu' : 'Checkbox' ?></span>
                    </div>
                </label>
                <?php endforeach; ?>
            <?php else: ?>
                <p class="text-xs text-gray-400 col-span-full">Belum ada opsi yang tersedia. Buat opsi baru di bawah.</p>
            <?php endif; ?>
        </div>
    </div>

    <div class="border-t border-gray-100 pt-4">
        <button type="button" onclick="toggleNewOptions()"
            class="inline-flex items-center gap-1.5 text-sm font-medium text-indigo-600 hover:text-indigo-800 transition-colors">
            <svg id="newOptionsChevron" xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="transition-transform"><polyline points="9 18 15 12 9 6"/></svg>
            Buat Opsi Baru
        </button>

        <div id="newOptionsSection" class="hidden mt-3 space-y-4">
            <p class="text-xs text-gray-400">Buat grup opsi kustom baru untuk menu ini. Grup yang dibuat akan tersedia di halaman Opsi Menu untuk digunakan nanti.</p>
            <div id="newGroupsContainer" class="space-y-4"></div>

            <button type="button" onclick="addNewOptionGroup()"
                class="inline-flex items-center gap-1.5 rounded-xl border border-dashed border-gray-300 px-4 py-2 text-sm font-medium text-gray-600 hover:border-indigo-300 hover:text-indigo-600 hover:bg-indigo-50 transition-colors">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="M12 5v14"/></svg>
                Tambah Grup Opsi
            </button>
        </div>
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
        <a href="<?= base_url('admin/menus') ?>"
            class="rounded-xl border border-gray-300 px-4 py-2.5 text-sm font-medium text-gray-700 hover:bg-gray-50">Batal</a>
        <button type="submit"
            class="rounded-xl bg-indigo-600 px-5 py-2.5 text-sm font-medium text-white hover:bg-indigo-700"><?= esc($submitLabel) ?></button>
    </div>
</form>

<script>
let newGroupCounter = 0;

function toggleNewOptions() {
    const section = document.getElementById('newOptionsSection');
    const chevron = document.getElementById('newOptionsChevron');
    section.classList.toggle('hidden');
    chevron.style.transform = section.classList.contains('hidden') ? '' : 'rotate(90deg)';
}

function addNewOptionGroup() {
    const idx = newGroupCounter++;
    const container = document.getElementById('newGroupsContainer');

    const div = document.createElement('div');
    div.className = 'new-option-group rounded-xl border border-gray-200 bg-gray-50 p-4 space-y-3';
    div.id = `newGroup_${idx}`;
    div.innerHTML = `
        <div class="flex items-center justify-between">
            <span class="text-xs font-semibold uppercase tracking-wide text-gray-500">Grup Opsi Baru</span>
            <button type="button" onclick="removeNewOptionGroup(this)"
                class="text-red-400 hover:text-red-600 p-1 rounded-lg hover:bg-red-50 transition-colors">
                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
            </button>
        </div>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
            <div class="md:col-span-2">
                <label class="block text-xs font-medium text-gray-600 mb-1">Nama Opsi</label>
                <input type="text" name="new_option_groups[${idx}][name]"
                    class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:border-indigo-500 focus:ring-indigo-100"
                    placeholder="Contoh: Susu, Topping, Level Pedas">
            </div>
            <div>
                <label class="block text-xs font-medium text-gray-600 mb-1">Tipe</label>
                <select name="new_option_groups[${idx}][type]"
                    onchange="toggleNewGroupType(${idx})"
                    class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:border-indigo-500 focus:ring-indigo-100">
                    <option value="select">Pilih Satu</option>
                    <option value="checkbox">Checkbox (On/Off)</option>
                </select>
            </div>
            <div class="flex items-end pb-2">
                <label class="inline-flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" name="new_option_groups[${idx}][is_required]" value="1"
                        class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-100">
                    <span class="text-xs font-medium text-gray-600">Wajib</span>
                </label>
            </div>
        </div>
        <div id="newGroupValues_${idx}">
            <label class="block text-xs font-medium text-gray-600 mb-1">Nilai Opsi</label>
            <div class="overflow-hidden rounded-lg border border-gray-200">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="px-3 py-2 text-left text-xs font-semibold uppercase tracking-wide text-gray-500 w-1/2">Label</th>
                            <th class="px-3 py-2 text-left text-xs font-semibold uppercase tracking-wide text-gray-500 w-24">Tambah Harga</th>
                            <th class="px-3 py-2 text-center text-xs font-semibold uppercase tracking-wide text-gray-500 w-16">Default</th>
                            <th class="px-3 py-2 text-center text-xs font-semibold uppercase tracking-wide text-gray-500 w-12"></th>
                        </tr>
                    </thead>
                    <tbody id="newGroupValuesBody_${idx}" class="divide-y divide-gray-200 bg-white">
                        <tr class="value-row">
                            <td class="px-3 py-2">
                                <input type="text" name="new_option_groups[${idx}][values][0][label]"
                                    class="w-full rounded-lg border border-gray-300 px-3 py-1.5 text-sm focus:outline-none focus:ring-2 focus:border-indigo-500 focus:ring-indigo-100"
                                    placeholder="Contoh: Susu Sapi">
                            </td>
                            <td class="px-3 py-2">
                                <input type="number" name="new_option_groups[${idx}][values][0][price_modifier]" value="0"
                                    class="w-full rounded-lg border border-gray-300 px-3 py-1.5 text-sm focus:outline-none focus:ring-2 focus:border-indigo-500 focus:ring-indigo-100"
                                    placeholder="0">
                            </td>
                            <td class="px-3 py-2 text-center">
                                <input type="radio" name="new_option_groups[${idx}][default_idx]" value="0"
                                    class="rounded-full border-gray-300 text-indigo-600 focus:ring-indigo-100">
                            </td>
                            <td class="px-3 py-2 text-center">
                                <button type="button" onclick="removeValueRow(this)"
                                    class="text-red-400 hover:text-red-600 p-0.5 rounded hover:bg-red-50 transition-colors">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18"/><path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/><path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"/></svg>
                                </button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <button type="button" onclick="addValueRow(${idx})"
                class="mt-2 inline-flex items-center gap-1 text-xs font-medium text-indigo-600 hover:text-indigo-800 transition-colors">
                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="M12 5v14"/></svg>
                Tambah Nilai
            </button>
        </div>
        <div id="newGroupCheckboxOnly_${idx}" class="hidden">
            <p class="text-xs text-gray-400 italic">Tipe checkbox tidak memerlukan nilai — pelanggan cukup centang (on/off).</p>
        </div>
    `;
    container.appendChild(div);
}

function addValueRow(groupIdx) {
    const tbody = document.getElementById(`newGroupValuesBody_${groupIdx}`);
    const rows = tbody.querySelectorAll('.value-row');
    const rowIdx = rows.length;

    const tr = document.createElement('tr');
    tr.className = 'value-row';
    tr.innerHTML = `
        <td class="px-3 py-2">
            <input type="text" name="new_option_groups[${groupIdx}][values][${rowIdx}][label]"
                class="w-full rounded-lg border border-gray-300 px-3 py-1.5 text-sm focus:outline-none focus:ring-2 focus:border-indigo-500 focus:ring-indigo-100"
                placeholder="Contoh: Susu Sapi">
        </td>
        <td class="px-3 py-2">
            <input type="number" name="new_option_groups[${groupIdx}][values][${rowIdx}][price_modifier]" value="0"
                class="w-full rounded-lg border border-gray-300 px-3 py-1.5 text-sm focus:outline-none focus:ring-2 focus:border-indigo-500 focus:ring-indigo-100"
                placeholder="0">
        </td>
        <td class="px-3 py-2 text-center">
            <input type="radio" name="new_option_groups[${groupIdx}][default_idx]" value="${rowIdx}"
                class="rounded-full border-gray-300 text-indigo-600 focus:ring-indigo-100">
        </td>
        <td class="px-3 py-2 text-center">
            <button type="button" onclick="removeValueRow(this)"
                class="text-red-400 hover:text-red-600 p-0.5 rounded hover:bg-red-50 transition-colors">
                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18"/><path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/><path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"/></svg>
            </button>
        </td>
    `;
    tbody.appendChild(tr);
}

function removeNewOptionGroup(btn) {
    btn.closest('.new-option-group').remove();
}

function removeValueRow(btn) {
    const row = btn.closest('.value-row');
    const tbody = row.closest('tbody');
    row.remove();
    if (tbody.querySelectorAll('.value-row').length === 0) {
        const groupIdx = tbody.id.replace('newGroupValuesBody_', '');
        addValueRow(parseInt(groupIdx));
    }
}

function toggleNewGroupType(groupIdx) {
    const select = document.querySelector(`select[name="new_option_groups[${groupIdx}][type]"]`);
    const isCheckbox = select?.value === 'checkbox';
    const valuesDiv = document.getElementById(`newGroupValues_${groupIdx}`);
    const checkboxOnly = document.getElementById(`newGroupCheckboxOnly_${groupIdx}`);
    if (valuesDiv) valuesDiv.classList.toggle('hidden', isCheckbox);
    if (checkboxOnly) checkboxOnly.classList.toggle('hidden', !isCheckbox);
}

// Image preview & validation
const allowedTypes = ['image/jpeg', 'image/png', 'image/webp'];
const maxSize = 2 * 1024 * 1024;

function validateFile(file) {
    if (!allowedTypes.includes(file.type)) {
        return { valid: false, error: 'Format harus JPG, PNG, atau WEBP' };
    }
    if (file.size > maxSize) {
        return { valid: false, error: 'Maks 2MB per file' };
    }
    return { valid: true };
}

let selectedFiles = [];

function renderPreview(files) {
    const container = document.getElementById('imagePreview');
    const errorEl = document.getElementById('imageError');
    container.innerHTML = '';
    container.classList.add('hidden');
    errorEl.classList.add('hidden');

    selectedFiles = Array.from(files);

    if (!selectedFiles || selectedFiles.length === 0) return;

    container.classList.remove('hidden');
    let validCount = 0;

    selectedFiles.forEach((file, i) => {
        const result = validateFile(file);
        if (result.valid) validCount++;

        const reader = new FileReader();
        const card = document.createElement('div');
        card.className = 'relative rounded-lg border overflow-hidden group';

        reader.onload = function (e) {
            const removeBtn = result.valid ? `
                <button type="button" onclick="removePreviewFile(${i})"
                    class="absolute top-1 right-1 w-6 h-6 flex items-center justify-center rounded-full bg-black/50 text-white opacity-0 group-hover:opacity-100 hover:bg-red-500 transition-opacity text-xs font-bold"
                    title="Hapus gambar ini">&times;</button>
            ` : '';
            card.innerHTML = `
                <img src="${e.target.result}" alt="${file.name}" class="w-full h-24 object-cover">
                ${removeBtn}
                <div class="px-2 py-1.5 text-xs ${result.valid ? 'text-gray-700' : 'text-red-600'}">
                    <p class="truncate font-medium">${file.name}</p>
                    <p>${(file.size / 1024).toFixed(0)} KB ${!result.valid ? '— ' + result.error : ''}</p>
                </div>
                ${!result.valid ? '<div class="absolute inset-0 bg-red-500/10 rounded-lg"></div>' : ''}
            `;
        };
        reader.readAsDataURL(file);
        container.appendChild(card);
    });

    updatePreviewStatus(validCount);
}

function removeExistingImage(btn, filename) {
    const item = btn.closest('.existing-image-item');
    item.classList.add('hidden');
    const input = item.querySelector('input[name="removed_images[]"]');
    input.disabled = false;
}

function removePreviewFile(index) {
    selectedFiles.splice(index, 1);

    const dt = new DataTransfer();
    selectedFiles.forEach(f => dt.items.add(f));
    document.getElementById('images').files = dt.files;

    renderPreview(selectedFiles);
}

function updatePreviewStatus(validCount) {
    const errorEl = document.getElementById('imageError');
    if (validCount === 0) {
        errorEl.textContent = 'Belum ada file yang valid. Upload minimal 1 gambar.';
        errorEl.className = 'mt-2 text-sm text-red-600';
        errorEl.classList.remove('hidden');
    } else if (validCount > 3) {
        errorEl.textContent = 'Maksimal 3 gambar. Hapus beberapa file.';
        errorEl.className = 'mt-2 text-sm text-red-600';
        errorEl.classList.remove('hidden');
    } else {
        errorEl.textContent = validCount + ' file valid siap diupload.';
        errorEl.className = 'mt-2 text-sm text-green-600';
        errorEl.classList.remove('hidden');
    }
}

document.getElementById('images').addEventListener('change', function () {
    renderPreview(this.files);
});

document.querySelector('form').addEventListener('submit', function (e) {
    const input = document.getElementById('images');
    const files = input.files;
    if (!files || files.length === 0) return;

    let validCount = 0;
    Array.from(files).forEach(f => {
        if (validateFile(f).valid) validCount++;
    });

    if (validCount === 0) {
        e.preventDefault();
        document.getElementById('imageError').textContent = 'Upload minimal 1 gambar yang valid.';
        document.getElementById('imageError').className = 'mt-2 text-sm text-red-600';
        document.getElementById('imageError').classList.remove('hidden');
        input.focus();
    }
});
</script>
