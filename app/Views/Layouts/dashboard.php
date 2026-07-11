<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php
    $pageTitle = $pageTitle ?? 'Dashboard';
    $displayRole = $role ?? (session()->get('role') ?: 'guest');
    $displayName = $name ?? (session()->get('name') ?: 'User');
    ?>
    <title><?= esc($pageTitle) ?> - Caffe Ordering</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
    #sidebar {
        transition: transform 0.3s ease, width 0.2s ease, opacity 0.2s ease;
    }

    #content-wrapper {
        transition: margin-left 0.2s ease;
    }

    @media (max-width: 1023px) {
        #sidebar {
            transform: translateX(-100%);
            width: 16rem !important;
        }

        body.sidebar-open #sidebar {
            transform: translateX(0);
        }

        body.sidebar-open #sidebar-backdrop {
            display: block;
        }

        #sidebar-backdrop {
            display: none;
        }

        #content-wrapper {
            margin-left: 0;
        }
    }

    @media (min-width: 1024px) {
        #sidebar {
            width: 16rem;
        }

        #content-wrapper {
            margin-left: 16rem;
        }

        body.sidebar-collapsed #sidebar {
            width: 4rem;
        }

        body.sidebar-collapsed #content-wrapper {
            margin-left: 4rem;
        }

        body.sidebar-collapsed .sidebar-label {
            display: none;
        }

        body.sidebar-collapsed .branding-full {
            display: none;
        }

        body.sidebar-collapsed .branding-header {
            justify-content: center;
        }

        body.sidebar-collapsed .icon-expanded {
            display: none;
        }

        body.sidebar-collapsed .icon-collapsed {
            display: block;
        }

        body.sidebar-collapsed .sidebar-logout {
            justify-content: center;
            padding-left: 0;
            padding-right: 0;
        }

        #sidebar-backdrop {
            display: none;
        }
    }
    .sidebar-menu-group.submenu-open .submenu-toggle svg {
        transform: rotate(180deg);
    }
    body.sidebar-collapsed .submenu-children {
        display: none !important;
    }
    body.sidebar-collapsed .submenu-toggle {
        display: none;
    }
    .menu-active {
        color: #4338ca !important;
    }
    </style>
    <?= $this->renderSection('styles') ?>
</head>

<body class="bg-gray-100 min-h-screen">
    <div id="sidebar-backdrop" class="fixed inset-0 bg-black/30 z-30" onclick="closeMobileSidebar()"></div>

    <div class="flex min-h-screen">
        <?php if (in_array($displayRole, ['admin', 'kasir', 'barista', 'kitchen', 'qc'])): ?>
        <?= view('Component/sidebar', ['role' => $displayRole]) ?>
        <?php endif; ?>

        <div id="content-wrapper" class="flex-1 flex flex-col min-w-0">
            <nav class="sticky top-0 z-30 bg-white border-b border-gray-200">
                <div class="px-4 sm:px-6 lg:px-8">
                    <div class="flex justify-between h-16 items-center">
                        <div class="flex items-center gap-2">
                            <button onclick="openMobileSidebar()"
                                class="lg:hidden  rounded-md text-gray-600 hover:bg-gray-100 hover:text-gray-800">
                                <i data-lucide="menu" class="w-5 h-5"></i>
                            </button>
                            <span
                                class="bg-indigo-100 text-indigo-700 text-xs font-medium px-2 py-0.5 rounded-full capitalize">
                                <?= esc($displayRole) ?>
                            </span>
                        </div>
                        <span class="text-sm text-gray-600"><?= esc($displayName) ?></span>
                    </div>
                </div>
            </nav>

            <main class="flex-1 px-4 sm:px-6 lg:px-8 py-8">
                <?php if ($msg = session()->getFlashdata('error')): ?>
                <?= view('Component/alert', ['type' => 'error', 'message' => $msg]) ?>
                <?php elseif ($msg = session()->getFlashdata('success')): ?>
                <?= view('Component/alert', ['type' => 'success', 'message' => $msg]) ?>
                <?php endif; ?>

                <?= $this->renderSection('content') ?>
            </main>
        </div>
    </div>

    <script>
    function toggleSidebar() {
        document.body.classList.toggle('sidebar-collapsed');
    }

    function openMobileSidebar() {
        document.body.classList.add('sidebar-open');
    }

    function closeMobileSidebar() {
        document.body.classList.remove('sidebar-open');
    }
    function toggleSubmenu(btn) {
        const group = btn.closest('.sidebar-menu-group');
        group.classList.toggle('submenu-open');
        group.querySelector('.submenu-children').classList.toggle('hidden');
    }
    document.addEventListener('DOMContentLoaded', () => {
        lucide.createIcons();
        document.querySelectorAll('#sidebar a').forEach(el => {
            el.addEventListener('click', () => {
                if (window.innerWidth < 1024) closeMobileSidebar();
            });
        });
    });
    </script>
</body>

</html>