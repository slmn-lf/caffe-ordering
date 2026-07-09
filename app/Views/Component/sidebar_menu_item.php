<?php
$label = $label ?? '';
$url = $url ?? '#';
$icon = $icon ?? '';
$isActive = $isActive ?? false;
$isDanger = $isDanger ?? false;
$children = $children ?? [];
$hasActiveChild = $hasActiveChild ?? false;

$baseClass = 'flex items-center gap-2 px-4 py-3 text-sm font-medium border-l-2 sidebar-menu-item';
$activeClass = 'text-indigo-800 menu-active';
$inactiveClass = $isDanger
    ? 'text-red-600 hover:bg-red-50 border-transparent'
    : 'text-gray-600 hover:bg-gray-50 hover:text-gray-800 border-transparent';
?>

<?php if (!empty($children)): ?>
<div class="sidebar-menu-group">
    <div class="flex items-center <?= $baseClass ?> <?= $isActive ? $activeClass : $inactiveClass ?>">
        <a href="<?= esc($url) ?>" class="flex items-center gap-2 flex-1 min-w-0">
            <i data-lucide="<?= esc($icon) ?>" class="w-4 h-4 shrink-0"></i>
            <span class="sidebar-label"><?= esc($label) ?></span>
        </a>
        <button onclick="toggleSubmenu(this)"
            class="submenu-toggle p-1 rounded hover:bg-gray-200 transition-colors shrink-0">
            <i data-lucide="chevron-down" class="w-3.5 h-3.5 transition-transform duration-200"></i>
        </button>
    </div>
    <div class="submenu-children hidden">
        <?php foreach ($children as $child): ?>
        <a href="<?= esc(base_url($child['url'] ?? 'admin/users')) ?>"
           class="flex items-center gap-2 pl-9 pr-4 py-2.5 text-sm font-medium border-l-2 sidebar-menu-item <?= ($child['isActive'] ?? false) ? $activeClass : 'text-gray-500 hover:text-gray-700 hover:bg-gray-50 border-transparent' ?>">
            <i data-lucide="<?= esc($child['icon'] ?? 'circle') ?>" class="w-3.5 h-3.5 shrink-0"></i>
            <span class="sidebar-label"><?= esc($child['label'] ?? '') ?></span>
        </a>
        <?php endforeach; ?>
    </div>
</div>
<?php else: ?>
<a href="<?= esc($url) ?>"
   class="<?= $baseClass ?> <?= $isActive ? $activeClass : $inactiveClass ?>">
    <i data-lucide="<?= esc($icon) ?>" class="w-4 h-4 shrink-0"></i>
    <span class="sidebar-label"><?= esc($label) ?></span>
</a>
<?php endif; ?>
