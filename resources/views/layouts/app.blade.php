<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'WMS' }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
:root {
    --wms-sidebar: #20242c;
    --wms-accent: #1677ff;
    --wms-muted: #f5f7fb;
}

html,
body {
    height: 100%;
}

body {
    min-height: 100vh;
    display: flex;
    flex-direction: column;
    background: var(--wms-muted);
}

main {
    flex: 1;
}

.footer-login {
    position: fixed;
    bottom: 0;
    left: 0;
    right: 0;
    text-align: center;
    padding: 12px;
    color: #6c757d;
    font-size: .875rem;
    z-index: 1000;
}

.footer-wms {
    background: #fff;
    border-top: 1px solid #dee2e6;
    color: #6c757d;
    font-size: .875rem;
    padding: 12px 24px;
    text-align: center;
}

/* Saat login dan ada sidebar */
@media (min-width: 992px) {
    .footer-auth {
        margin-left: 280px;
    }
}

/* Mobile */
@media (max-width: 991.98px) {
    .footer-auth {
        margin-left: 0;
    }
}

.sidebar {
    width: 280px;
    background: var(--wms-sidebar);
    color: #fff;
    height: 100vh;
    display: flex;
    flex-direction: column;
}
.sidebar-header {
    padding: 1rem;
    flex-shrink: 0;
    border-bottom: 1px solid rgba(255,255,255,.08);
}


.sidebar-menu::-webkit-scrollbar {
    width: 6px;
}

.sidebar-menu::-webkit-scrollbar-thumb {
    background: rgba(255,255,255,.2);
    border-radius: 10px;
}

.sidebar-menu::-webkit-scrollbar-thumb:hover {
    background: rgba(255,255,255,.4);
}
.sidebar-menu {
    flex: 1;
    overflow-y: auto;
    overflow-x: hidden;
    padding: 1rem;
}
.sidebar .nav-link {
    color: rgba(255,255,255,.78);
    border-radius: .375rem;
    display: flex;
    gap: .65rem;
    align-items: center;
    min-height: 42px;
}

.sidebar .nav-link.active,
.sidebar .nav-link:hover {
    background: rgba(255,255,255,.1);
    color: #fff;
}

.content {
    min-width: 0;
}

.stat-card {
    border: 0;
    border-left: 4px solid var(--wms-accent);
    border-radius: .5rem;
}

.table > :not(caption) > * > * {
    vertical-align: middle;
}

.action-buttons {
    display: flex;
    gap: .35rem;
    flex-wrap: wrap;
}

@media (min-width: 992px) {

    .desktop-sidebar {
        display: block;
    }

    .content {
        margin-left: 280px;
    }

    .footer-wms {
        margin-left: 280px;
    }
}

@media (max-width: 991.98px) {

    .footer-wms {
        margin-left: 0;
    }
}
    </style>
    @stack('head')
</head>
<body>
@auth
    @php
        $user = auth()->user();
        $menu = [
            ['label' => 'Dashboard', 'icon' => 'layout-dashboard', 'route' => 'dashboard', 'roles' => ['super_admin', 'admin_gudang', 'supervisor_gudang']],
            ['label' => 'Master Barang', 'icon' => 'package', 'route' => 'items.index', 'roles' => ['super_admin']],
            ['label' => 'Kategori Barang', 'icon' => 'tags', 'route' => 'categories.index', 'roles' => ['super_admin']],
            ['label' => 'Supplier', 'icon' => 'truck', 'route' => 'suppliers.index', 'roles' => ['super_admin']],
            ['label' => 'Barang Masuk', 'icon' => 'log-in', 'route' => 'stock-ins.index', 'roles' => ['super_admin', 'admin_gudang']],
            ['label' => 'Barang Keluar', 'icon' => 'log-out', 'route' => 'stock-outs.index', 'roles' => ['super_admin', 'admin_gudang']],
            ['label' => 'Approval Masuk', 'icon' => 'check-check', 'route' => 'approvals.stock-ins', 'roles' => ['super_admin', 'supervisor_gudang']],
            ['label' => 'Approval Keluar', 'icon' => 'clipboard-check', 'route' => 'approvals.stock-outs', 'roles' => ['super_admin', 'supervisor_gudang']],
            ['label' => 'Monitoring Stok', 'icon' => 'activity', 'route' => 'monitoring.index', 'roles' => ['super_admin', 'admin_gudang', 'supervisor_gudang']],
            ['label' => 'Laporan Masuk', 'icon' => 'file-input', 'route' => 'reports.stock-ins', 'roles' => ['super_admin', 'supervisor_gudang']],
            ['label' => 'Laporan Keluar', 'icon' => 'file-output', 'route' => 'reports.stock-outs', 'roles' => ['super_admin', 'supervisor_gudang']],
            ['label' => 'Laporan Stok', 'icon' => 'file-spreadsheet', 'route' => 'reports.stocks', 'roles' => ['super_admin', 'supervisor_gudang']],
            ['label' => 'Manajemen User', 'icon' => 'users', 'route' => 'users.index', 'roles' => ['super_admin']],
            ['label' => 'Audit Log', 'icon' => 'history', 'route' => 'audit-logs.index', 'roles' => ['super_admin']],
            ['label' => 'Pengaturan', 'icon' => 'settings', 'route' => 'settings.index', 'roles' => ['super_admin']],
        ];
    @endphp
    <aside class="sidebar desktop-sidebar position-fixed top-0 start-0 bottom-0 d-none d-lg-flex">
        @include('partials.sidebar', ['menu' => $menu, 'user' => $user])
    </aside>
    <div class="offcanvas offcanvas-start sidebar" tabindex="-1" id="mobileSidebar">
        <div class="offcanvas-body p-3">
            @include('partials.sidebar', ['menu' => $menu, 'user' => $user])
        </div>
    </div>
@endauth

<main class="@auth content @endauth">
    @auth
        <nav class="navbar bg-white border-bottom sticky-top">
            <div class="container-fluid px-3 px-lg-4">
                <button class="btn btn-outline-secondary d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileSidebar" aria-label="Menu">
                    <i data-lucide="menu"></i>
                </button>
                <div>
                    <div class="fw-semibold">{{ $title ?? 'Warehouse Management System' }}</div>
                    <small class="text-secondary">{{ $user->role?->display_name }}</small>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="btn btn-outline-danger btn-sm" type="submit">
                        <i data-lucide="log-out"></i>
                        Logout
                    </button>
                </form>
            </div>
        </nav>
    @endauth

    <div class="@auth container-fluid p-3 p-lg-4 @endauth">
        @include('partials.alerts')
        @yield('content')
      
    </div>
      
    
</main>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://unpkg.com/lucide@latest/dist/umd/lucide.min.js"></script>
<script>
    window.addEventListener('DOMContentLoaded', function () {
        if (window.lucide) {
            window.lucide.createIcons({ attrs: { width: 18, height: 18 } });
        }
    });
</script>
@guest
<footer class="footer-login">
    © {{ date('Y') }}
    <strong>WMS</strong> |
    Created by  <strong>Andri</strong> | <strong>Rizky</strong> |<strong>Surya</strong> |
    Version 1.0
</footer>
@endguest

@auth
<footer class="footer-wms footer-auth">
    © {{ date('Y') }}
    <strong>WMS</strong> |
    Created by <strong>Rizky Ilahi</strong> |
    Version 1.0
</footer>
@endauth

@stack('scripts')
</body>
</html>

