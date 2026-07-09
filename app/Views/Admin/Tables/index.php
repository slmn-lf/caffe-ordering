<?= $this->extend('Layouts/dashboard') ?>

<?= $this->section('title') ?><?= esc($pageTitle ?? 'Table Management') ?><?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="max-w-6xl mx-auto">
    <div class="flex items-center justify-between mb-6">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">Table Management</h2>
            <p class="text-sm text-gray-500">Kelola meja yang tersedia di setiap area cafe.</p>
        </div>
        <a href="<?= base_url('admin/tables/create') ?>"
            class="rounded-xl bg-indigo-600 px-4 py-2.5 text-sm font-medium text-white hover:bg-indigo-700">
            Create Table
        </a>
    </div>

    <div class="flex flex-wrap items-center gap-3 mb-4">
        <input type="text" name="search" id="filter-search" value="<?= esc($search ?? '') ?>"
            placeholder="Cari nama meja..." autocomplete="on" autofocus
            class="rounded-xl border border-gray-300 px-4 py-2.5 text-sm focus:outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100 w-64">

        <select name="area_id" id="filter-area"
            class="rounded-xl border border-gray-300 px-4 py-2.5 text-sm focus:outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100">
            <option value="">Semua Area</option>
            <?php foreach ($areas as $a): ?>
            <option value="<?= $a->id ?>" <?= (string) ($areaId ?? '') === (string) $a->id ? 'selected' : '' ?>>
                <?= esc($a->name) ?>
            </option>
            <?php endforeach; ?>
        </select>

        <select name="status" id="filter-status"
            class="rounded-xl border border-gray-300 px-4 py-2.5 text-sm focus:outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100">
            <option value="">Semua Status</option>
            <option value="1" <?= $status === '1' ? 'selected' : '' ?>>Aktif</option>
            <option value="0" <?= $status === '0' ? 'selected' : '' ?>>Nonaktif</option>
        </select>

        <?php if ($search !== '' || ($areaId ?? '') !== '' || ($status ?? '') !== ''): ?>
        <a href="<?= base_url('admin/tables') ?>" class="p-2.5 rounded-xl border border-gray-300 hover:bg-gray-50">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none"
                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                class="text-gray-400">
                <path d="M18 6 6 18" />
                <path d="m6 6 12 12" />
            </svg>
        </a>
        <?php endif; ?>
    </div>

    <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">Nama
                            Meja</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">Area
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">
                            Active</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">Aksi
                        </th>
                    </tr>
                </thead>
                <tbody id="table-rows" class="divide-y divide-gray-200 bg-white">
                    <?= view('Admin/Tables/_table_rows', ['tables' => $tables]) ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
var debounceTimer;

document.getElementById('filter-search').addEventListener('input', function() {
    clearTimeout(debounceTimer);
    debounceTimer = setTimeout(fetchTableRows, 300);
});

document.getElementById('filter-area').addEventListener('change', fetchTableRows);
document.getElementById('filter-status').addEventListener('change', fetchTableRows);

function fetchTableRows() {
    var params = new URLSearchParams();
    var search = document.getElementById('filter-search').value;
    var areaId = document.getElementById('filter-area').value;
    var status = document.getElementById('filter-status').value;
    if (search) params.set('search', search);
    if (areaId) params.set('area_id', areaId);
    if (status) params.set('status', status);

    fetch('<?= base_url('admin/tables') ?>?' + params.toString(), {
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(function(r) {
            return r.text();
        })
        .then(function(html) {
            document.getElementById('table-rows').innerHTML = html;
            if (typeof lucide !== 'undefined') lucide.createIcons();
        });
}

if (typeof lucide !== 'undefined') lucide.createIcons();
</script>
<?= $this->endSection() ?>