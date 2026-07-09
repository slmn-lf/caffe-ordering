<?php
$formAction = $formAction ?? base_url('admin/users');
$formMethod = $formMethod ?? 'post';
$submitLabel = $submitLabel ?? 'Simpan User';
$form = $form ?? [
    'name'      => '',
    'email'     => '',
    'role'      => 'kasir',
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
        <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Nama</label>
        <input type="text" id="name" name="name" value="<?= esc($form['name'] ?? '') ?>"
            class="w-full rounded-xl border <?= isset($validation) && $validation->hasError('name') ? 'border-red-300 focus:border-red-500 focus:ring-red-100' : 'border-gray-300 focus:border-indigo-500 focus:ring-indigo-100' ?> px-4 py-2.5 focus:outline-none focus:ring-2"
            placeholder="Nama user">
        <?php if (isset($validation) && $validation->hasError('name')): ?>
        <p class="mt-1 text-sm text-red-600"><?= esc($validation->getError('name')) ?></p>
        <?php endif; ?>
    </div>

    <div>
        <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email</label>
        <input type="email" id="email" name="email" value="<?= esc($form['email'] ?? '') ?>"
            class="w-full rounded-xl border <?= isset($validation) && $validation->hasError('email') ? 'border-red-300 focus:border-red-500 focus:ring-red-100' : 'border-gray-300 focus:border-indigo-500 focus:ring-indigo-100' ?> px-4 py-2.5 focus:outline-none focus:ring-2"
            placeholder="user@email.com">
        <?php if (isset($validation) && $validation->hasError('email')): ?>
        <p class="mt-1 text-sm text-red-600"><?= esc($validation->getError('email')) ?></p>
        <?php endif; ?>
    </div>

    <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
        <div>
            <label for="role" class="block text-sm font-medium text-gray-700 mb-1">Role</label>
            <select id="role" name="role"
                class="w-full rounded-xl border <?= isset($validation) && $validation->hasError('role') ? 'border-red-300 focus:border-red-500 focus:ring-red-100' : 'border-gray-300 focus:border-indigo-500 focus:ring-indigo-100' ?> px-4 py-2.5 focus:outline-none focus:ring-2">
                <?php foreach ($roles as $role): ?>
                <option value="<?= esc($role) ?>" <?= ($form['role'] ?? 'kasir') === $role ? 'selected' : '' ?>>
                    <?= esc(ucfirst($role)) ?></option>
                <?php endforeach; ?>
            </select>
            <?php if (isset($validation) && $validation->hasError('role')): ?>
            <p class="mt-1 text-sm text-red-600"><?= esc($validation->getError('role')) ?></p>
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
    </div>

    <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
        <div>
            <label for="password" class="block text-sm font-medium text-gray-700 mb-1">Password</label>
            <input type="password" id="password" name="password"
                class="w-full rounded-xl border <?= isset($validation) && $validation->hasError('password') ? 'border-red-300 focus:border-red-500 focus:ring-red-100' : 'border-gray-300 focus:border-indigo-500 focus:ring-indigo-100' ?> px-4 py-2.5 focus:outline-none focus:ring-2"
                placeholder="<?= $isEdit ? 'Kosongkan jika tidak diubah' : 'Minimal 8 karakter' ?>">
            <?php if (isset($validation) && $validation->hasError('password')): ?>
            <p class="mt-1 text-sm text-red-600"><?= esc($validation->getError('password')) ?></p>
            <?php endif; ?>
        </div>

        <div>
            <label for="confirm_password" class="block text-sm font-medium text-gray-700 mb-1">Konfirmasi
                Password</label>
            <input type="password" id="confirm_password" name="confirm_password"
                class="w-full rounded-xl border <?= isset($validation) && $validation->hasError('confirm_password') ? 'border-red-300 focus:border-red-500 focus:ring-red-100' : 'border-gray-300 focus:border-indigo-500 focus:ring-indigo-100' ?> px-4 py-2.5 focus:outline-none focus:ring-2"
                placeholder="Ulangi password">
            <?php if (isset($validation) && $validation->hasError('confirm_password')): ?>
            <p class="mt-1 text-sm text-red-600"><?= esc($validation->getError('confirm_password')) ?></p>
            <?php endif; ?>
        </div>
    </div>

    <div class="flex items-center justify-end gap-3 pt-2">
        <a href="<?= base_url('admin/users') ?>"
            class="rounded-xl border border-gray-300 px-4 py-2.5 text-sm font-medium text-gray-700 hover:bg-gray-50">Batal</a>
        <button type="submit"
            class="rounded-xl bg-indigo-600 px-5 py-2.5 text-sm font-medium text-white hover:bg-indigo-700"><?= esc($submitLabel) ?></button>
    </div>
</form>