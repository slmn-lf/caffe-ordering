<?= $this->extend('Layouts/dashboard') ?>

<?= $this->section('title') ?><?= esc($pageTitle ?? 'Menu Management') ?><?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="max-w-6xl mx-auto">
    <div class="flex items-center justify-between mb-6">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">Menu Management</h2>
            <p class="text-sm text-gray-500">Kelola menu makanan & minuman yang tersedia.</p>
        </div>
        <a href="<?= base_url('admin/menus/create') ?>" class="rounded-xl bg-indigo-600 px-4 py-2.5 text-sm font-medium text-white hover:bg-indigo-700">
            Create Menu
        </a>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4">
        <?php if (!empty($menus)): ?>
            <?php foreach ($menus as $menu): ?>
                <div class="bg-white rounded-2xl border border-gray-200 shadow-sm hover:shadow-md transition-shadow">
                    <div>
                        <div class="aspect-square bg-gray-100 rounded-xl overflow-hidden relative">
                            <?php
                            $menuImages = is_string($menu->images) ? json_decode($menu->images, true) : ($menu->images ?? []);
                            if (!is_array($menuImages)) $menuImages = [];
                            $firstImg = !empty($menuImages) ? $menuImages[0] : null;
                            if ($firstImg && file_exists(FCPATH . 'uploads/menus/' . $firstImg)):
                            ?>
                                <img src="<?= base_url('uploads/menus/' . $firstImg) ?>" alt="<?= esc($menu->name) ?>" class="w-full h-full object-cover">
                            <?php else: ?>
                                <img src="<?= base_url('placeholder.png') ?>" alt="<?= esc($menu->name) ?>" class="w-full h-full object-cover">
                            <?php endif; ?>
                            <?php if (!empty($menuImages) && count($menuImages) > 1): ?>
                                <span class="absolute top-2 right-2 bg-black/50 text-white text-[10px] px-1.5 py-0.5 rounded-full">+<?= count($menuImages) - 1 ?></span>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="p-4">
                        <div class="flex items-start justify-between mb-1">
                            <h3 class="text-sm font-semibold text-gray-900"><?= esc($menu->name) ?></h3>
                            <span class="text-sm font-bold text-indigo-600">Rp<?= number_format($menu->price, 0, ',', '.') ?></span>
                        </div>
                        <div class="flex items-center gap-2 mb-3">
                            <span class="inline-flex rounded-full px-2 py-0.5 text-xs font-medium <?= $menu->category_type === 'makanan' ? 'bg-orange-100 text-orange-700' : 'bg-blue-100 text-blue-700' ?>">
                                <?= esc($menu->category_name ?? '-') ?>
                            </span>
                            <?php if ((int) $menu->is_active !== 1): ?>
                                <span class="inline-flex rounded-full bg-gray-100 px-2 py-0.5 text-xs font-medium text-gray-600">Nonaktif</span>
                            <?php endif; ?>
                        </div>
                        <div class="flex items-center gap-2">
                            <a href="<?= base_url('admin/menus/' . $menu->id . '/edit') ?>" class="flex-1 text-center rounded-lg border border-gray-300 px-3 py-1.5 text-xs font-medium text-gray-700 hover:bg-gray-50">Edit</a>
                            <form action="<?= base_url('admin/menus/' . $menu->id) ?>" method="post" onsubmit="return confirm('Yakin ingin menghapus menu ini?')" class="flex-1">
                                <?= csrf_field() ?>
                                <input type="hidden" name="_method" value="DELETE">
                                <button type="submit" class="w-full rounded-lg border border-red-200 bg-red-50 px-3 py-1.5 text-xs font-medium text-red-700 hover:bg-red-100">Delete</button>
                            </form>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="col-span-full text-center py-16 text-sm text-gray-500">
                Belum ada menu yang terdaftar.
            </div>
        <?php endif; ?>
    </div>
</div>
<?= $this->endSection() ?>
