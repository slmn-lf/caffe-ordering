<?php
$currentPath = uri_string();
$role = $role ?? 'guest';

$isActive = function(array $item) use ($currentPath): bool {
    $path = $item['url'];
    if ($currentPath === $path) return true;
    if (!empty($item['section']) && str_starts_with($currentPath, $path . '/')) return true;
    return false;
};

$menuItems = [
    ['label' => 'Dashboard', 'url' => 'dashboard', 'icon' => 'layout-dashboard'],
];

if ($role === 'admin' || has_permission('users', 'read')) {
    $menuItems[] = [
        'label'    => 'Users',
        'url'      => 'admin/users',
        'icon'     => 'users',
        'section'  => true,
        'children' => ($role === 'admin' || has_permission('users', 'write'))
            ? [['label' => 'Create User', 'url' => 'admin/users/create', 'icon' => 'user-plus']]
            : [],
    ];
}

if ($role === 'admin' || has_permission('menus', 'read')) {
    $menuItems[] = [
        'label'    => 'Categories',
        'url'      => 'admin/categories',
        'icon'     => 'list',
        'section'  => true,
        'children' => ($role === 'admin' || has_permission('menus', 'write'))
            ? [['label' => 'Create Category', 'url' => 'admin/categories/create', 'icon' => 'plus-circle']]
            : [],
    ];
}

if ($role === 'admin' || has_permission('menus', 'read')) {
    $children = [];

    if ($role === 'admin' || has_permission('menus', 'write')) {
        $children[] = ['label' => 'Create Menu', 'url' => 'admin/menus/create', 'icon' => 'plus-circle'];
    }

    $children[] = ['label' => 'Opsi Menu', 'url' => 'admin/option-groups', 'icon' => 'sliders'];

    if ($role === 'admin' || has_permission('menus', 'write')) {
        $children[] = ['label' => 'Tambah Opsi', 'url' => 'admin/option-groups/create', 'icon' => 'plus-circle'];
    }

    $menuItems[] = [
        'label'    => 'Menu Items',
        'url'      => 'admin/menus',
        'icon'     => 'utensils',
        'section'  => true,
        'children' => $children,
    ];
}

if ($role === 'admin' || has_permission('areas', 'read')) {
    $menuItems[] = [
        'label'    => 'Areas',
        'url'      => 'admin/areas',
        'icon'     => 'map-pin',
        'section'  => true,
        'children' => ($role === 'admin' || has_permission('areas', 'write'))
            ? [['label' => 'Create Area', 'url' => 'admin/areas/create', 'icon' => 'plus-circle']]
            : [],
    ];
}

if ($role === 'admin' || has_permission('tables', 'read')) {
    $menuItems[] = [
        'label'    => 'Tables',
        'url'      => 'admin/tables',
        'icon'     => 'square',
        'section'  => true,
        'children' => ($role === 'admin' || has_permission('tables', 'write'))
            ? [['label' => 'Create Table', 'url' => 'admin/tables/create', 'icon' => 'plus-circle']]
            : [],
    ];
}

if ($role === 'admin' || has_permission('orders', 'read')) {
    $menuItems[] = [
        'label' => 'Orders',
        'url'   => 'admin/orders',
        'icon'  => 'shopping-cart',
    ];
}

if ($role === 'admin' || $role === 'kasir') {
    $menuItems[] = [
        'label' => 'Pesanan Manual',
        'url'   => 'kasir/order',
        'icon'  => 'clipboard-list',
    ];
}

if ($role === 'admin' || $role === 'kasir') {
    $menuItems[] = [
        'label' => 'Siap Ambil',
        'url'   => 'kasir/order/list',
        'icon'  => 'package-open',
    ];
}

if ($role === 'admin' || $role === 'qc' || has_permission('orders', 'read')) {
    $menuItems[] = [
        'label' => 'QC Station',
        'url'   => 'qc/orders',
        'icon'  => 'clipboard-check',
    ];
}

if ($role === 'admin' || $role === 'kitchen') {
    $menuItems[] = [
        'label' => 'Display Dapur',
        'url'   => 'kitchen/orders',
        'icon'  => 'cooking-pot',
    ];
}

if ($role === 'admin' || $role === 'barista') {
    $menuItems[] = [
        'label' => 'Display Barista',
        'url'   => 'barista/orders',
        'icon'  => 'coffee',
    ];
}
?>
<aside id="sidebar"
    class="fixed inset-y-0 left-0 z-40 bg-white border-r border-gray-200 flex flex-col overflow-hidden">
    <div class="branding-header h-16 flex items-center justify-between px-4  shrink-0">
        <h1 class="text-xl font-bold text-neutral-800 whitespace-nowrap branding-full">Caffe Ordering</h1>
        <button onclick="toggleSidebar()"
            class="p-1.5 rounded-md text-gray-500 hover:bg-gray-100 hover:text-gray-700 transition-colors">
            <i data-lucide="chevron-left" class="w-4 h-4 icon-expanded"></i>
            <i data-lucide="chevron-right" class="w-4 h-4 icon-collapsed hidden"></i>
        </button>
    </div>

    <nav class="flex flex-col flex-1 overflow-y-auto py-2">
        <?php foreach ($menuItems as $item):
            $itemActive = $isActive($item);
            $children = [];
            $hasActiveChild = false;
            foreach ($item['children'] ?? [] as $child):
                $childActive = $isActive($child);
                if ($childActive) $hasActiveChild = true;
                $children[] = $child + ['isActive' => $childActive];
            endforeach;
        ?>
        <?= view('Component/sidebar_menu_item', [
            'label'          => $item['label'],
            'url'            => base_url($item['url']),
            'icon'           => $item['icon'],
            'isActive'       => $itemActive,
            'children'       => $children,
            'hasActiveChild' => $hasActiveChild,
        ]) ?>
        <?php endforeach; ?>
    </nav>

    <div class="border-t border-gray-200 py-2 shrink-0">
        <a href="<?= base_url('logout') ?>"
            class="sidebar-logout flex items-center gap-2 px-4 py-3 text-sm text-red-600 hover:bg-red-50 border-l-2 border-transparent">
            <i data-lucide="log-out" class="w-4 h-4"></i>
            <span class="sidebar-label">Logout</span>
        </a>
    </div>
</aside>
