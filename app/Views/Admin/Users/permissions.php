<?= $this->extend('Layouts/dashboard') ?>

<?= $this->section('title') ?><?= esc($pageTitle ?? 'Izin Khusus') ?><?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="max-w-3xl mx-auto">
    <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6">
        <div class="mb-6">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-2xl font-bold text-gray-800">Izin Khusus</h2>
                    <p class="text-sm text-gray-500 mt-1">
                    Atur akses khusus untuk <span class="font-medium text-gray-700"><?= esc($user->name) ?></span>
                    (<?= esc($user->role) ?>)
                    </p>
                </div>
                <a href="<?= base_url('admin/users') ?>"
                    class="rounded-lg border border-gray-300 px-3 py-1.5 text-xs font-medium text-gray-700 hover:bg-gray-50">
                    Kembali
                </a>
            </div>
        </div>

        <form action="<?= base_url('admin/users/' . $user->id . '/permissions') ?>" method="post">
            <?= csrf_field() ?>
            <input type="hidden" name="_method" value="PUT">

            <div class="space-y-2">
                <?php foreach ($permissions as $perm): ?>
                <?php $currentLevel = $userPermMap[$perm->id] ?? ''; ?>
                <div class="flex items-center justify-between p-4 rounded-xl border border-gray-200">
                    <div>
                        <p class="text-sm font-medium text-gray-800"><?= esc($perm->name) ?></p>
                        <p class="text-xs text-gray-400"><?= esc($perm->description ?? '') ?></p>
                    </div>
                    <select name="permissions[<?= $perm->id ?>]"
                        class="rounded-lg border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:border-indigo-400">
                        <option value="">Tidak ada</option>
                        <option value="read" <?= $currentLevel === 'read' ? 'selected' : '' ?>>Read Only</option>
                        <option value="write" <?= $currentLevel === 'write' ? 'selected' : '' ?>>Read & Write</option>
                    </select>
                </div>
                <?php endforeach; ?>
            </div>

            <div class="mt-6 flex items-center gap-3">
                <button type="submit"
                    class="rounded-xl bg-indigo-600 px-6 py-2.5 text-sm font-medium text-white hover:bg-indigo-700">
                    Simpan Izin
                </button>
                <a href="<?= base_url('admin/users') ?>"
                    class="rounded-xl border border-gray-300 px-6 py-2.5 text-sm font-medium text-gray-700 hover:bg-gray-50">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>
<?= $this->endSection() ?>
