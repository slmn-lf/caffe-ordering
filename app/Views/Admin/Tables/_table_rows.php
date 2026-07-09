<?php if (!empty($tables)): ?>
<?php foreach ($tables as $table): ?>
<tr class="hover:bg-gray-50 justify-between">
    <td class="px-6 py-4 text-sm font-medium text-gray-900"><?= esc($table->table_name) ?></td>
    <td class="px-6 py-4 text-sm text-gray-600"><?= esc($table->area_name ?? '-') ?></td>
    <td class="px-6 py-4">
        <?php if ((int) $table->is_active === 1): ?>
        <span
            class="inline-flex rounded-full bg-green-100 px-2.5 py-1 text-xs font-semibold text-green-700">Aktif</span>
        <?php else: ?>
        <span
            class="inline-flex rounded-full bg-gray-100 px-2.5 py-1 text-xs font-semibold text-gray-600">Nonaktif</span>
        <?php endif; ?>
    </td>
    <td class="px-6 py-4">
        <div class="flex items-center  gap-2">
            <a href="<?= base_url('admin/tables/' . $table->id . '/edit') ?>" title="Edit"
                class="rounded-lg border border-gray-300 p-1.5 text-gray-600 hover:bg-gray-50">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M17 3a2.85 2.83 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5Z" />
                    <path d="m15 5 4 4" />
                </svg>
            </a>
            <a href="<?= base_url('admin/tables/' . $table->id . '/qr') ?>" title="QR Code" target="_blank"
                class="rounded-lg border border-gray-300 p-1.5 text-gray-600 hover:bg-gray-50">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <rect width="5" height="5" x="3" y="3" rx="1" />
                    <rect width="5" height="5" x="16" y="3" rx="1" />
                    <rect width="5" height="5" x="3" y="16" rx="1" />
                    <path d="M21 16h-3a2 2 0 0 0-2 2v3" />
                    <path d="M21 21v.01" />
                    <path d="M12 7v3a2 2 0 0 1-2 2H7" />
                    <path d="M3 12h.01" />
                    <path d="M12 3h.01" />
                    <path d="M12 16v.01" />
                    <path d="M16 12h1" />
                    <path d="M21 12v.01" />
                    <path d="M12 21v-1" />
                </svg>
            </a>
            <form action="<?= base_url('admin/tables/' . $table->id) ?>" method="post"
                onsubmit="return confirm('Yakin ingin menghapus meja ini?')" class="inline">
                <?= csrf_field() ?>
                <input type="hidden" name="_method" value="DELETE">
                <button type="submit" title="Hapus"
                    class="rounded-lg border border-red-200 bg-red-50 p-1.5 text-red-600 hover:bg-red-100">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M3 6h18" />
                        <path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6" />
                        <path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2" />
                        <line x1="10" x2="10" y1="11" y2="17" />
                        <line x1="14" x2="14" y1="11" y2="17" />
                    </svg>
                </button>
            </form>
        </div>
    </td>
</tr>
<?php endforeach; ?>
<?php else: ?>
<tr>
    <td colspan="4" class="px-6 py-10 text-center text-sm text-gray-500">Tidak ada meja yang ditemukan.</td>
</tr>
<?php endif; ?>