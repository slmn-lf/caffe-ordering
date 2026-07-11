<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title><?= esc($pageTitle) ?> - Caffe Ordering</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
    .modal-open { overflow: hidden; }
    .menu-card:active { transform: scale(0.97); }
    .gallery-dot.active { background: #4f46e5; width: 24px; }
    .no-scrollbar::-webkit-scrollbar { display: none; }
    .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
    #detailModal { transition: opacity 0.2s ease; }
    #detailModal.hidden { display: none; }
    #detailModal .modal-content { transition: transform 0.3s ease; transform: translateY(0); }
    #detailModal.hidden .modal-content { transform: translateY(100%); }
    @media (min-width: 1024px) {
        #topBar { position: sticky !important; top: 0 !important; left: auto !important; right: auto !important; z-index: 10 !important; }
        #catPills { position: sticky !important; top: 56px !important; z-index: 10 !important; }
        #detailModal .modal-content {
            position: fixed !important; top: 50% !important; left: 50% !important;
            right: auto !important; bottom: auto !important;
            transform: translate(-50%, -50%) !important;
            border-radius: 1rem !important;
        max-width: 56rem !important; max-height: 80vh !important; height: 80vh !important;
        width: 100%;
    }
    #detailModal .modal-content .gallery-dot { display: none; }
    }
    </style>
</head>

<body class="bg-gray-50 min-h-screen font-sans antialiased">

    <!-- Top Bar -->
    <header id="topBar" class="fixed top-0 left-0 right-0 z-30 bg-white border-b border-gray-200 h-14">
        <div class="flex items-center gap-3 px-4 h-full">
            <span class="text-sm font-bold text-gray-800 shrink-0"><?= esc($table->table_name) ?></span>
            <input id="searchInput" type="text" placeholder="Cari menu..."
                class="flex-1 text-sm bg-gray-100 rounded-xl px-4 py-2 outline-none focus:ring-2 focus:ring-indigo-300 min-w-0">
        </div>
    </header>

    <!-- Category Pills -->
    <div id="catPills" class="sticky top-14 z-20 bg-gray-50 border-b no-scrollbar">
        <div class="flex items-center gap-1 overflow-x-auto whitespace-nowrap px-4 py-1 no-scrollbar">
            <?php foreach ($categories as $cat): ?>
            <button data-cat="<?= esc($cat->name) ?>"
                class="cat-pill px-3 text-sm font-medium rounded-lg text-gray-600 hover:text-gray-800 hover:bg-gray-100 transition-colors"
                onclick="scrollToCategory('<?= esc($cat->name) ?>')"><?= esc($cat->name) ?></button>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- Menu Sections -->
    <div class="px-4 pt-28 pb-24 space-y-8">
        <?php if (!empty($groupedMenus)): ?>
        <?php foreach ($groupedMenus as $type => $sections): ?>
        <?php foreach ($sections as $section): ?>
        <?php $cat = $section['category']; $menus = $section['menus']; ?>
        <section data-section-cat="<?= esc($cat->name) ?>">
            <div class="flex items-center gap-2 mb-3">
                <span class="w-1 h-5 rounded-full <?= $type === 'makanan' ? 'bg-orange-500' : 'bg-blue-500' ?>"></span>
                <h3 class="text-base font-bold text-gray-800"><?= esc($cat->name) ?></h3>
                <span class="text-xs text-gray-400">(<?= count($menus) ?>)</span>
            </div>

            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-3">
                <?php foreach ($menus as $menu):
                    $menuImages = is_string($menu->images) ? json_decode($menu->images, true) : ($menu->images ?? []);
                    if (!is_array($menuImages)) $menuImages = [];
                    $firstImg = !empty($menuImages) ? $menuImages[0] : null;
                    $displayPrice = (int) $menu->price + (int) ($menu->default_modifier ?? 0);
                ?>
                <div class="menu-card bg-white rounded-2xl border border-gray-200 shadow-sm transition-all cursor-pointer"
                    data-category="<?= esc($cat->name) ?>" data-name="<?= strtolower(esc($menu->name)) ?>"
                    onclick="openDetail(<?= $menu->id ?>)">
                    <div>
                        <div class="aspect-square bg-gray-100 rounded-xl overflow-hidden relative">
                            <?php if ($firstImg && file_exists(FCPATH . 'uploads/menus/' . $firstImg)): ?>
                            <img src="<?= base_url('uploads/menus/' . $firstImg) ?>" alt="<?= esc($menu->name) ?>"
                                class="w-full h-full object-cover">
                            <?php else: ?>
                            <img src="<?= base_url('placeholder.png') ?>" alt="<?= esc($menu->name) ?>"
                                class="w-full h-full object-cover">
                            <?php endif; ?>
                            <?php if (!empty($menuImages) && count($menuImages) > 1): ?>
                            <span
                                class="absolute top-2 right-2 bg-black/40 text-white text-[10px] px-1.5 py-0.5 rounded-full">+<?= count($menuImages) - 1 ?></span>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="p-3">
                        <h4 class="text-sm font-semibold text-gray-900 leading-tight mb-1"><?= esc($menu->name) ?></h4>
                        <p class="text-sm font-bold text-indigo-600">Rp<?= number_format($displayPrice, 0, ',', '.') ?>
                        </p>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </section>
        <?php endforeach; ?>
        <?php endforeach; ?>
        <?php else: ?>
        <div class="text-center py-16">
            <div class="w-16 h-16 bg-gray-100 rounded-2xl flex items-center justify-center mx-auto mb-4">
                <i data-lucide="coffee" class="w-8 h-8 text-gray-300"></i>
            </div>
            <p class="text-sm text-gray-500">Belum ada menu tersedia saat ini.</p>
            <p class="text-xs text-gray-400 mt-1">Silakan hubungi staff kami.</p>
        </div>
        <?php endif; ?>
    </div>

    <!-- Floating Cart FAB -->
    <button id="fabCart" onclick="toggleCart()"
        class="fixed bottom-6 right-6 z-40 w-12 h-12 bg-indigo-600 hover:bg-indigo-700 rounded-xl shadow-lg flex items-center justify-center transition-colors">
        <i data-lucide="shopping-cart" class="w-6 h-6 text-white"></i>
        <span id="cartBadge"
            class="absolute -top-1 -right-1 w-5 h-5 bg-red-500 text-white text-[10px] font-bold rounded-full flex items-center justify-center hidden">0</span>
    </button>

    <!-- Detail Modal -->
    <div id="detailModal" class="fixed inset-0 z-50 hidden">
        <div class="absolute inset-0 bg-black/50" onclick="closeDetail()"></div>
        <div
            class="absolute bottom-0 left-0 right-0 bg-white rounded-t-3xl max-h-[90vh] flex flex-col shadow-2xl modal-content overflow-hidden">
            <div id="detailContent" class="overflow-y-auto lg:flex-1">
            </div>
        </div>
    </div>

    <!-- Cart Drawer -->
    <div id="cartDrawer" class="fixed inset-0 z-50 hidden">
        <div class="absolute inset-0 bg-black/40" onclick="toggleCart()"></div>
        <div class="absolute bottom-0 left-0 right-0 bg-white rounded-t-3xl max-h-[75vh] flex flex-col shadow-2xl">
            <div class="flex items-center justify-between px-5 py-4 border-b border-gray-100">
                <h3 class="text-base font-bold text-gray-800">Pesanan Kamu</h3>
                <button onclick="toggleCart()" class="p-1 rounded-lg hover:bg-gray-100">
                    <i data-lucide="x" class="w-5 h-5 text-gray-500"></i>
                </button>
            </div>
            <div id="cartItems" class="flex-1 overflow-y-auto px-5 py-3 space-y-3">
                <p class="text-sm text-gray-400 text-center py-8">Belum ada item yang dipilih.</p>
            </div>
            <div id="cartFooter" class="border-t border-gray-100 px-5 py-4 space-y-3 hidden">
                <input id="customerNameInput" type="text" placeholder="Nama Pemesan..."
                    class="w-full rounded-xl border border-gray-300 px-4 py-2.5 text-sm outline-none focus:ring-2 focus:ring-indigo-300 focus:border-indigo-400">
                <div class="flex items-center justify-between">
                    <span class="text-sm text-gray-600">Total</span>
                    <span id="cartTotal" class="text-lg font-bold text-gray-800">Rp0</span>
                </div>
                <button onclick="checkout()" id="checkoutBtn"
                    class="w-full rounded-xl bg-indigo-600 py-3 text-sm font-bold text-white hover:bg-indigo-700 transition-colors">
                    Pesan Sekarang
                </button>
            </div>
        </div>
    </div>

    <script>
    let cart = [];
    let checkoutLoading = false;
    const allMenus = {};
    <?php if (!empty($groupedMenus)): ?>
    <?php foreach ($groupedMenus as $type => $sections): ?>
    <?php foreach ($sections as $section): ?>
    <?php foreach ($section['menus'] as $menu):
        $menuImages = is_string($menu->images) ? json_decode($menu->images, true) : ($menu->images ?? []);
        if (!is_array($menuImages)) $menuImages = [];
    ?>
    allMenus[<?= $menu->id ?>] = {
        id: <?= $menu->id ?>,
        name: <?= json_encode($menu->name) ?>,
        price: <?= (int) $menu->price ?>,
        description: <?= json_encode($menu->description ?? '') ?>,
        images: <?= json_encode($menuImages) ?>,
        option_group_ids: <?= json_encode($menu->option_group_ids ?? []) ?>,
        default_modifier: <?= (int) ($menu->default_modifier ?? 0) ?>,
        options: <?= json_encode($menu->options_data ?? []) ?>,
        category_name: <?= json_encode($menu->category_name) ?>
    };
    <?php endforeach; ?>
    <?php endforeach; ?>
    <?php endforeach; ?>
    <?php endif; ?>

    const TABLE_TOKEN = <?= json_encode($table->token) ?>;
    const BASE_URL = <?= json_encode(base_url()) ?>;

    lucide.createIcons();

    // ── Search Filter ──
    const searchInput = document.getElementById('searchInput');
    searchInput.addEventListener('input', filterMenus);

    function filterMenus() {
        const q = searchInput.value.trim().toLowerCase();
        document.querySelectorAll('[data-section-cat]').forEach(section => {
            const cards = section.querySelectorAll('.menu-card');
            let visibleCount = 0;
            cards.forEach(card => {
                const matchName = !q || card.dataset.name.includes(q);
                card.style.display = matchName ? '' : 'none';
                if (matchName) visibleCount++;
            });
            section.style.display = visibleCount > 0 ? '' : 'none';
        });
    }

    // ── Category Navigation ──
    function scrollToCategory(cat) {
        if (!cat) { window.scrollTo({ top: 0, behavior: 'smooth' }); return; }
        const section = document.querySelector(`[data-section-cat="${CSS.escape(cat)}"]`);
        if (section) section.scrollIntoView({ behavior: 'smooth', block: 'start' });
    }

    function setActivePill(cat) {
        document.querySelectorAll('.cat-pill').forEach(el => {
            const isActive = el.dataset.cat === cat;
            el.classList.toggle('text-indigo-600', isActive);
            el.classList.toggle('bg-indigo-50', isActive);
            el.classList.toggle('text-gray-600', !isActive);
            el.classList.toggle('bg-transparent', !isActive);
            el.classList.toggle('hover:bg-gray-100', !isActive);
        });
    }

    const sectionEls = document.querySelectorAll('[data-section-cat]');
    if (sectionEls.length > 0) {
        const observer = new IntersectionObserver((entries) => {
            let best = { cat: '', ratio: 0 };
            entries.forEach(entry => {
                if (entry.intersectionRatio > best.ratio) {
                    best = { cat: entry.target.dataset.sectionCat, ratio: entry.intersectionRatio };
                }
            });
            if (best.cat) setActivePill(best.cat);
        }, { threshold: [0, 0.25, 0.5, 0.75, 1] });
        sectionEls.forEach(el => observer.observe(el));
    }

    // ── Cart ──
    function toggleCart() {
        const drawer = document.getElementById('cartDrawer');
        drawer.classList.toggle('hidden');
        document.body.classList.toggle('modal-open');
        lucide.createIcons();
    }

    function getMenuTotal(menu) {
        let optTotal = 0;
        if (menu.selectedOptions && Array.isArray(menu.selectedOptions)) {
            menu.selectedOptions.forEach(o => {
                if (o.price_modifier) optTotal += o.price_modifier;
            });
        }
        return menu.price + optTotal;
    }

    function openDetail(menuId) {
        const menu = allMenus[menuId];
        if (!menu) return;

        const modal = document.getElementById('detailModal');
        const content = document.getElementById('detailContent');
        modal.classList.remove('hidden');
        document.body.classList.add('modal-open');

    const imgCount = menu.images ? menu.images.filter(i => i).length : 0;
    let galleryHtml = '';
    if (imgCount > 0) {
        galleryHtml = `<div class="relative lg:h-full lg:flex lg:flex-col">
                <div id="galleryTrack" class="flex overflow-x-auto snap-x snap-mandatory no-scrollbar lg:h-full">`;
        menu.images.forEach((img, idx) => {
            if (!img) return;
            galleryHtml += `
                    <div class="snap-center shrink-0 w-full aspect-[4/3] lg:aspect-auto lg:h-full bg-gray-100 flex items-center justify-center lg:rounded-xl lg:overflow-hidden">
                        <img src="<?= base_url('uploads/menus/') ?>${img}" alt="${menu.name}" class="w-full h-full object-cover" loading="lazy">
                    </div>`;
        });
        galleryHtml += `</div>
                <div class="absolute bottom-3 left-1/2 -translate-x-1/2 flex gap-1.5">
                    ${menu.images.filter(i => i).map((_, i) =>
                        `<span class="gallery-dot w-2 h-2 rounded-full bg-white/60 transition-all ${i === 0 ? 'active' : ''}"></span>`
                    ).join('')}
                </div>`;
        if (imgCount > 1) {
            galleryHtml += `
                <button onclick="event.stopPropagation();galleryScroll(-1)" class="absolute left-2 top-1/2 -translate-y-1/2 w-9 h-9 bg-white/80 hover:bg-white rounded-full flex items-center justify-center shadow-sm transition-colors">
                    <i data-lucide="chevron-left" class="w-5 h-5 text-gray-700"></i>
                </button>
                <button onclick="event.stopPropagation();galleryScroll(1)" class="absolute right-2 top-1/2 -translate-y-1/2 w-9 h-9 bg-white/80 hover:bg-white rounded-full flex items-center justify-center shadow-sm transition-colors">
                    <i data-lucide="chevron-right" class="w-5 h-5 text-gray-700"></i>
                </button>`;
        }
        galleryHtml += `</div>`;
    } else {
        galleryHtml = `<div class="aspect-[4/3] lg:aspect-auto lg:h-full bg-gray-100 flex items-center justify-center"><img src="<?= base_url('placeholder.png') ?>" alt="${menu.name}" class="w-full h-full object-cover"></div>`;
    }

        let optionsHtml = '';
        if (menu.options && menu.options.length > 0) {
            optionsHtml = `<div class="px-5 py-3 border-t border-gray-100 space-y-4">`;
            menu.options.forEach((optGroup, gi) => {
                const group = optGroup.group;
                const values = optGroup.values || [];
                const isRequired = group.is_required === '1' || group.is_required === true;
                const isSelect = group.type === 'select';

                optionsHtml += `<div class="option-group" data-group-index="${gi}">
                        <div class="flex items-center gap-1 mb-2">
                            <span class="text-sm font-semibold text-gray-700">${group.name}</span>
                            ${isRequired ? '<span class="text-xs text-red-500">*wajib</span>' : '<span class="text-xs text-gray-400">(opsional)</span>'}
                        </div>`;

                if (isSelect) {
                    let defaultChecked = false;
                    if (!isRequired) {
                        optionsHtml += `<label class="flex items-center gap-3 px-3 py-2 rounded-lg border border-gray-200 cursor-pointer hover:border-indigo-300 transition-colors mb-1">
                                <input type="radio" name="opt_${gi}" value="0"
                                    ${!isRequired ? 'checked' : ''}
                                    onchange="updateDetailPrice(${menuId})"
                                    class="rounded-full border-gray-300 text-indigo-600 focus:ring-indigo-100">
                                <span class="text-sm text-gray-500">Tidak pilih</span>
                            </label>`;
                    }
                    values.forEach((v, vi) => {
                        const isDefault = v.is_default === '1' || v.is_default === true;
                        const checked = isDefault || (!isRequired && !defaultChecked && vi === 0 && !values.some(vv => vv.is_default));
                        if (isDefault) defaultChecked = true;
                        optionsHtml += `<label class="flex items-center gap-3 px-3 py-2 rounded-lg border border-gray-200 cursor-pointer hover:border-indigo-300 transition-colors mb-1">
                                <input type="radio" name="opt_${gi}" value="${v.id}"
                                    ${checked ? 'checked' : ''}
                                    data-modifier="${v.price_modifier ?? 0}"
                                    onchange="updateDetailPrice(${menuId})"
                                    class="rounded-full border-gray-300 text-indigo-600 focus:ring-indigo-100">
                                <span class="text-sm text-gray-700 flex-1">${v.label}</span>
                                ${v.price_modifier > 0 ? `<span class="text-xs font-medium text-indigo-600">+Rp${Number(v.price_modifier).toLocaleString('id-ID')}</span>` : ''}
                            </label>`;
                    });
                } else {
                    values.forEach((v) => {
                        const isDefault = v.is_default === '1' || v.is_default === true;
                        optionsHtml += `<label class="flex items-center gap-3 px-3 py-2 rounded-lg border border-gray-200 cursor-pointer hover:border-indigo-300 transition-colors mb-1">
                                <input type="checkbox" name="opt_${gi}" value="${v.id}"
                                    ${isRequired || isDefault ? 'checked' : ''}
                                    ${isRequired ? 'disabled' : ''}
                                    data-modifier="${v.price_modifier ?? 0}"
                                    onchange="updateDetailPrice(${menuId})"
                                    class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-100">
                                <span class="text-sm text-gray-700 flex-1">${v.label}</span>
                                ${v.price_modifier > 0 ? `<span class="text-xs font-medium text-indigo-600">+Rp${Number(v.price_modifier).toLocaleString('id-ID')}</span>` : ''}
                            </label>`;
                    });
                }

                optionsHtml += `</div>`;
            });
            optionsHtml += `</div>`;
        }

        const desc = menu.description ? `<p class="text-sm text-gray-600 leading-relaxed">${menu.description}</p>` : '';
        const isDesktop = window.innerWidth >= 1024;

        if (isDesktop) {
            content.innerHTML = `
                <div class="lg:flex lg:flex-row lg:h-full lg:gap-0">
                    <div class="lg:w-1/2 lg:h-full lg:overflow-hidden lg:bg-gray-100 lg:flex lg:items-center lg:justify-center">
                        <div class="lg:w-full lg:aspect-[3/4] lg:rounded-2xl lg:overflow-hidden">
                            ${galleryHtml}
                        </div>
                    </div>
                    <div class="lg:w-1/2 lg:flex lg:flex-col lg:h-full lg:relative">
                        <div class="lg:shrink-0 lg:p-6 lg:pb-0">
                            <div class="flex items-start justify-between mb-3">
                                <div class="space-y-1">
                                    <span class="inline-flex rounded-full px-2.5 py-0.5 text-xs font-medium bg-indigo-50 text-indigo-600">${menu.category_name}</span>
                                    <h3 class="text-xl font-bold text-gray-900">${menu.name}</h3>
                                </div>
                                <button onclick="closeDetail()" class="ml-4 w-8 h-8 bg-white border border-gray-200 rounded-full flex items-center justify-center shadow-sm hover:bg-gray-100 transition-colors shrink-0">
                                    <i data-lucide="x" class="w-4 h-4 text-gray-500"></i>
                                </button>
                            </div>
                            <p id="detailPrice" class="text-2xl font-bold text-indigo-600 mb-3">Rp${(menu.price + (menu.default_modifier || 0)).toLocaleString('id-ID')}</p>
                            ${desc ? `<div class="text-sm text-gray-500 leading-relaxed mb-4">${desc}</div>` : ''}
                            <div class="border-t border-gray-100 -mx-6"></div>
                        </div>
                        <div class="lg:flex-1 lg:overflow-y-auto lg:px-6 lg:py-3">
                            ${optionsHtml.replace(/px-5\b/g, '').replace(/py-3\b/g, '').replace(/\bborder-t\s+border-gray-100\b/g, '').replace(/\s{2,}/g, ' ')}
                        </div>
                        <div class="lg:shrink-0 lg:px-6 lg:py-4 lg:border-t lg:border-gray-100">
                            <div class="flex items-center gap-4">
                                <div class="flex items-center border border-gray-200 rounded-xl">
                                    <button onclick="changeQty(-1)" class="px-3 py-2 text-gray-500 hover:text-gray-700 hover:bg-gray-50 rounded-l-xl transition-colors">
                                        <i data-lucide="minus" class="w-4 h-4"></i>
                                    </button>
                                    <span id="detailQty" class="px-4 py-2 text-sm font-semibold text-gray-800 min-w-[2rem] text-center">1</span>
                                    <button onclick="changeQty(1)" class="px-3 py-2 text-gray-500 hover:text-gray-700 hover:bg-gray-50 rounded-r-xl transition-colors">
                                        <i data-lucide="plus" class="w-4 h-4"></i>
                                    </button>
                                </div>
                                <button onclick="addFromDetail()" class="flex-1 rounded-xl bg-indigo-600 py-3 text-sm font-bold text-white hover:bg-indigo-700 transition-colors">
                                    + Tambah ke Pesanan
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            `;
        } else {
            content.innerHTML = `
                <div class="relative">
                    <button onclick="closeDetail()" class="absolute top-4 right-4 z-10 w-8 h-8 bg-white/80 backdrop-blur-sm rounded-full flex items-center justify-center shadow-sm">
                        <i data-lucide="x" class="w-4 h-4 text-gray-600"></i>
                    </button>
                    ${galleryHtml}
                </div>
                <div class="px-5 pt-4 pb-2 space-y-3">
                    <div>
                        <span class="inline-flex rounded-full px-2 py-0.5 text-xs font-medium bg-gray-100 text-gray-600 mb-1">${menu.category_name}</span>
                        <h3 class="text-lg font-bold text-gray-900">${menu.name}</h3>
                    </div>
                    <p id="detailPrice" class="text-2xl font-bold text-indigo-600">Rp${(menu.price + (menu.default_modifier || 0)).toLocaleString('id-ID')}</p>
                </div>
                ${desc ? `<div class="px-5 pb-3">${desc}</div>` : ''}
                ${optionsHtml}
                <div class="px-5 py-4 border-t border-gray-100 flex items-center gap-4">
                    <div class="flex items-center border border-gray-200 rounded-xl">
                        <button onclick="changeQty(-1)" class="px-3 py-2 text-gray-500 hover:text-gray-700 hover:bg-gray-50 rounded-l-xl transition-colors">
                            <i data-lucide="minus" class="w-4 h-4"></i>
                        </button>
                        <span id="detailQty" class="px-4 py-2 text-sm font-semibold text-gray-800 min-w-[2rem] text-center">1</span>
                        <button onclick="changeQty(1)" class="px-3 py-2 text-gray-500 hover:text-gray-700 hover:bg-gray-50 rounded-r-xl transition-colors">
                            <i data-lucide="plus" class="w-4 h-4"></i>
                        </button>
                    </div>
                    <button onclick="addFromDetail()" class="flex-1 rounded-xl bg-indigo-600 py-3 text-sm font-bold text-white hover:bg-indigo-700 transition-colors">
                        + Tambah ke Pesanan
                    </button>
                </div>
            `;
        }
        modal.dataset.menuId = menuId;
        modal.dataset.qty = '1';
        lucide.createIcons();

        const track = document.getElementById('galleryTrack');
        if (track) {
            track.addEventListener('scroll', function () {
                const dots = this.parentElement.querySelectorAll('.gallery-dot');
                if (!dots.length) return;
                const idx = Math.round(this.scrollLeft / this.clientWidth);
                dots.forEach((d, i) => d.classList.toggle('active', i === idx));
            });
        }
    }

    function updateDetailPrice(menuId) {
        const menu = allMenus[menuId];
        if (!menu) return;

        const content = document.getElementById('detailContent');
        const optionGroups = content.querySelectorAll('.option-group');
        let totalModifier = 0;

        optionGroups.forEach(og => {
            const inputs = og.querySelectorAll('input[type="radio"]:checked, input[type="checkbox"]:checked');
            inputs.forEach(inp => {
                const mod = parseInt(inp.dataset.modifier) || 0;
                totalModifier += mod;
            });
        });

        const priceEl = document.getElementById('detailPrice');
        if (priceEl) {
            priceEl.textContent = 'Rp' + (menu.price + totalModifier).toLocaleString('id-ID');
        }
    }

    function closeDetail() {
        const modal = document.getElementById('detailModal');
        modal.classList.add('hidden');
        document.body.classList.remove('modal-open');
    }

    function galleryScroll(dir) {
        const track = document.getElementById('galleryTrack');
        if (!track) return;
        track.scrollBy({ left: track.clientWidth * dir, behavior: 'smooth' });
    }

    let modal = document.getElementById('detailModal');

    function changeQty(delta) {
        const span = document.getElementById('detailQty');
        let qty = parseInt(modal.dataset.qty || '1');
        qty = Math.max(1, qty + delta);
        modal.dataset.qty = qty;
        span.textContent = qty;
    }

    function getSelectedOptions(menu) {
        const content = document.getElementById('detailContent');
        if (!content) return [];

        const optionGroups = content.querySelectorAll('.option-group');
        const selected = [];

        optionGroups.forEach(og => {
            const inputs = og.querySelectorAll('input[type="radio"]:checked, input[type="checkbox"]:checked');
            inputs.forEach(inp => {
                const val = parseInt(inp.value);
                if (val > 0) {
                    selected.push({
                        value_id: val,
                        price_modifier: parseInt(inp.dataset.modifier) || 0,
                    });
                }
            });
        });

        return selected;
    }

    function addFromDetail() {
        const menuId = parseInt(modal.dataset.menuId);
        const qty = parseInt(modal.dataset.qty || '1');
        const menu = allMenus[menuId];
        if (!menu) return;

        const selectedOptions = getSelectedOptions(menu);
        const optionsModSum = selectedOptions.reduce((s, o) => s + (o.price_modifier || 0), 0);

        const existing = cart.find(item =>
            item.menuId === menuId &&
            JSON.stringify(item.selectedOptions) === JSON.stringify(selectedOptions)
        );

        if (existing) {
            existing.qty += qty;
        } else {
            cart.push({
                menuId,
                name: menu.name,
                price: menu.price,
                qty,
                selectedOptions,
                optionsModSum,
            });
        }

        closeDetail();
        updateCartUI();
    }

    function removeFromCart(index) {
        const item = cart[index];
        if (item.qty > 1) {
            item.qty -= 1;
        } else {
            cart.splice(index, 1);
        }
        updateCartUI();
    }

    function getOptionLabel(menuId, valueId) {
        const menu = allMenus[menuId];
        if (!menu || !menu.options) return 'Opsi #' + valueId;
        for (const og of menu.options) {
            for (const v of (og.values || [])) {
                if (v.id == valueId) return v.label;
            }
        }
        return 'Opsi #' + valueId;
    }

    function updateCartUI() {
        const badge = document.getElementById('cartBadge');
        const container = document.getElementById('cartItems');
        const footer = document.getElementById('cartFooter');
        const totalEl = document.getElementById('cartTotal');

        const totalQty = cart.reduce((sum, item) => sum + item.qty, 0);
        const totalPrice = cart.reduce((sum, item) => {
            const itemPrice = (item.price + (item.optionsModSum || 0)) * item.qty;
            return sum + itemPrice;
        }, 0);

        badge.textContent = totalQty > 0 ? totalQty : '';
        badge.classList.toggle('hidden', totalQty === 0);

        if (cart.length === 0) {
            container.innerHTML = '<p class="text-sm text-gray-400 text-center py-8">Belum ada item yang dipilih.</p>';
            footer.classList.add('hidden');
            return;
        }

        footer.classList.remove('hidden');
        totalEl.textContent = 'Rp' + totalPrice.toLocaleString('id-ID');

        let html = '';
        cart.forEach((item, idx) => {
            const unitPrice = item.price + (item.optionsModSum || 0);
            const itemTotal = unitPrice * item.qty;
            const isExpanded = window._cartExpandedIdx === idx;

            html += `
                <div class="border-b border-gray-50 last:border-0 ${isExpanded ? 'bg-indigo-50/30 -mx-5 px-5 rounded-lg' : ''}">
                    <div class="flex items-center justify-between py-2 cursor-pointer ${isExpanded ? '' : ''}"
                        onclick="toggleCartItemOptions(${idx})">
                        <div class="min-w-0 flex-1">
                            <p class="text-sm font-medium text-gray-800 truncate">${item.name}</p>
                            <p class="text-xs text-gray-400">Rp${unitPrice.toLocaleString('id-ID')} × ${item.qty}</p>
                            ${(item.selectedOptions && item.selectedOptions.length > 0) ? `
                                <div class="flex flex-wrap gap-1 mt-1">
                                    ${item.selectedOptions.map(o => {
                                        const label = getOptionLabel(item.menuId, o.value_id);
                                        const mod = o.price_modifier || 0;
                                        return `<span class="inline-flex items-center rounded-full bg-gray-100 px-1.5 py-0.5 text-[10px] font-medium text-gray-600">${label}${mod > 0 ? ' +Rp' + mod.toLocaleString('id-ID') : ''}</span>`;
                                    }).join('')}
                                </div>
                            ` : '<span class="text-xs text-gray-400">Tanpa opsi</span>'}
                        </div>
                        <div class="flex items-center gap-2 ml-3 shrink-0">
                            <span class="text-sm font-semibold text-gray-800">Rp${itemTotal.toLocaleString('id-ID')}</span>
                            <button onclick="event.stopPropagation();removeFromCart(${idx})" class="p-1 rounded-lg hover:bg-red-50 text-red-400 hover:text-red-600 transition-colors">
                                <i data-lucide="trash-2" class="w-4 h-4"></i>
                            </button>
                        </div>
                    </div>
                    ${isExpanded ? `<div class="pb-3 border-t border-gray-200 pt-3">${renderCartItemOptions(idx)}</div>` : ''}
                </div>
            `;
        });
        container.innerHTML = html;
        lucide.createIcons();
    }

    function toggleCartItemOptions(idx) {
        if (window._cartExpandedIdx === idx) {
            window._cartExpandedIdx = null;
        } else {
            window._cartExpandedIdx = idx;
        }
        updateCartUI();
    }

    function renderCartItemOptions(cartIdx) {
        const item = cart[cartIdx];
        if (!item) return '';
        const menu = allMenus[item.menuId];
        if (!menu || !menu.options || menu.options.length === 0) return '<p class="text-xs text-gray-400">Tidak ada opsi untuk menu ini.</p>';

        const selectedMap = {};
        (item.selectedOptions || []).forEach(o => { selectedMap[o.value_id] = true; });

        let html = '';
        menu.options.forEach((optGroup, gi) => {
            const group = optGroup.group;
            const values = optGroup.values || [];
            const isRequired = group.is_required === '1' || group.is_required === true;
            const isSelect = group.type === 'select';

            html += `<div class="mb-3">
                <div class="flex items-center gap-1 mb-1.5">
                    <span class="text-xs font-semibold text-gray-700">${group.name}</span>
                    ${isRequired ? '<span class="text-xs text-red-500">*</span>' : ''}
                </div>`;

            if (isSelect) {
                if (!isRequired) {
                    html += `<label class="flex items-center gap-2 px-2 py-1.5 rounded-lg border border-gray-200 cursor-pointer hover:border-indigo-300 transition-colors mb-0.5">
                        <input type="radio" name="cart_opt_${cartIdx}_${gi}" value="0"
                            ${(item.selectedOptions || []).length === 0 ? 'checked' : ''}
                            onchange="updateCartItemOption(${cartIdx}, ${gi}, 0, 0)"
                            class="rounded-full border-gray-300 text-indigo-600 focus:ring-indigo-100 w-3.5 h-3.5">
                        <span class="text-xs text-gray-500">Tidak pilih</span>
                    </label>`;
                }
                values.forEach((v) => {
                    const checked = selectedMap[v.id] || false;
                    html += `<label class="flex items-center gap-2 px-2 py-1.5 rounded-lg border border-gray-200 cursor-pointer hover:border-indigo-300 transition-colors mb-0.5 ${checked ? 'border-indigo-300 bg-indigo-50' : ''}">
                        <input type="radio" name="cart_opt_${cartIdx}_${gi}" value="${v.id}"
                            ${checked ? 'checked' : ''}
                            data-modifier="${v.price_modifier ?? 0}"
                            onchange="updateCartItemOption(${cartIdx}, ${gi}, ${v.id}, ${v.price_modifier ?? 0})"
                            class="rounded-full border-gray-300 text-indigo-600 focus:ring-indigo-100 w-3.5 h-3.5">
                        <span class="text-xs text-gray-700 flex-1">${v.label}</span>
                        ${v.price_modifier > 0 ? `<span class="text-xs font-medium text-indigo-600">+Rp${Number(v.price_modifier).toLocaleString('id-ID')}</span>` : ''}
                    </label>`;
                });
            } else {
                values.forEach((v) => {
                    const checked = selectedMap[v.id] || (isRequired && values.length === 1);
                    const disabled = isRequired && checked;
                    html += `<label class="flex items-center gap-2 px-2 py-1.5 rounded-lg border border-gray-200 cursor-pointer hover:border-indigo-300 transition-colors mb-0.5 ${checked ? 'border-indigo-300 bg-indigo-50' : ''}">
                        <input type="checkbox" name="cart_opt_${cartIdx}_${gi}" value="${v.id}"
                            ${checked ? 'checked' : ''}
                            ${disabled ? 'disabled' : ''}
                            data-modifier="${v.price_modifier ?? 0}"
                            onchange="updateCartItemOption(${cartIdx}, ${gi}, ${v.id}, ${v.price_modifier ?? 0})"
                            class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-100 w-3.5 h-3.5">
                        <span class="text-xs text-gray-700 flex-1">${v.label}</span>
                        ${v.price_modifier > 0 ? `<span class="text-xs font-medium text-indigo-600">+Rp${Number(v.price_modifier).toLocaleString('id-ID')}</span>` : ''}
                    </label>`;
                });
            }
            html += `</div>`;
        });

        html += `<div class="flex items-center gap-2 mt-2">
            <button onclick="changeCartItemQty(${cartIdx}, -1)" class="px-2 py-1 rounded-lg border border-gray-200 text-gray-500 hover:bg-gray-50 text-xs">−</button>
            <span class="text-sm font-semibold text-gray-800">${item.qty}</span>
            <button onclick="changeCartItemQty(${cartIdx}, 1)" class="px-2 py-1 rounded-lg border border-gray-200 text-gray-500 hover:bg-gray-50 text-xs">+</button>
        </div>`;

        return html;
    }

    function updateCartItemOption(cartIdx, groupIdx, valueId, priceModifier) {
        const item = cart[cartIdx];
        if (!item) return;

        const menu = allMenus[item.menuId];
        if (!menu || !menu.options || !menu.options[groupIdx]) return;

        const group = menu.options[groupIdx].group;
        const isSelect = group.type === 'select';

        if (isSelect) {
            if (valueId === 0) {
                item.selectedOptions = [];
            } else {
                item.selectedOptions = [{ value_id: valueId, price_modifier: priceModifier }];
            }
        } else {
            const existing = item.selectedOptions || [];
            const idx = existing.findIndex(o => {
                const v = menu.options[groupIdx].values.find(vv => vv.id == o.value_id);
                return v && v.group_id == group.id;
            });
            if (idx >= 0) {
                existing.splice(idx, 1);
            }
            if (valueId > 0) {
                const alreadyExists = existing.some(o => o.value_id === valueId);
                if (!alreadyExists) {
                    existing.push({ value_id: valueId, price_modifier: priceModifier });
                }
            }
            item.selectedOptions = existing;
        }

        item.optionsModSum = (item.selectedOptions || []).reduce((s, o) => s + (o.price_modifier || 0), 0);
        updateCartUI();
    }

    function changeCartItemQty(idx, delta) {
        const item = cart[idx];
        if (!item) return;
        item.qty = Math.max(1, item.qty + delta);
        updateCartUI();
    }

    async function checkout() {
        if (cart.length === 0 || checkoutLoading) return;

        const customerName = document.getElementById('customerNameInput').value.trim();
        if (!customerName) {
            alert('Silakan masukkan nama pemesan.');
            return;
        }

        checkoutLoading = true;
        const btn = document.getElementById('checkoutBtn');
        btn.textContent = 'Memproses...';
        btn.disabled = true;

        try {
            const res = await fetch(BASE_URL + 'order/submit', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                body: JSON.stringify({
                    table_token: TABLE_TOKEN,
                    customer_name: customerName,
                    items: cart.map(item => ({
                        menu_id: item.menuId,
                        qty: item.qty,
                        options: item.selectedOptions || [],
                    })),
                }),
            });

            const result = await res.json();

            if (result.success) {
                window.location.href = BASE_URL + 'order/success/' + result.token;
            } else {
                alert(result.message || 'Gagal memproses pesanan.');
            }
        } catch (e) {
            alert('Terjadi kesalahan. Silakan coba lagi.');
        } finally {
            checkoutLoading = false;
            btn.textContent = 'Pesan Sekarang';
            btn.disabled = false;
        }
    }
    </script>
</body>
</html>