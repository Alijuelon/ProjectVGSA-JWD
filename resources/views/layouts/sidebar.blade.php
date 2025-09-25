<style>
    /*
     * Styling untuk sidebar admin.
     * Menggunakan variabel CSS untuk warna agar mudah diubah.
     */
    :root {
        --dark-bg: #0f172a;
        /* Warna latar belakang sidebar */
        --primary-color: #1e3a8a;
        /* Warna latar belakang link aktif */
        --accent-color: #00aaff;
        /* Warna aksen untuk border atau hover */
    }

    .sidebar {
        width: 250px;
        min-height: 100vh;
        background-color: var(--dark-bg);
        color: #f8fafc;
        padding-top: 20px;
        transition: all 0.3s ease;
    }

    .sidebar .nav-link {
        color: #f8fafc;
        padding: 15px 20px;
        transition: all 0.3s ease;
        border-radius: 0;
    }

    .sidebar .nav-link.active {
        background-color: var(--primary-color);
        border-left: 4px solid var(--accent-color);
        color: white;
    }

    .sidebar .nav-link:hover {
        background-color: var(--primary-color);
    }

    .sidebar .dropdown-item.active {
        background-color: var(--primary-color);
        color: white;
    }

    .offcanvas {
        background-color: var(--dark-bg);
    }

    .offcanvas-header .btn-close {
        background-color: white;
    }

</style>

<!-- Sidebar untuk Desktop -->
<div class="sidebar d-none d-lg-flex flex-column p-3">
    <h4 class="text-center mb-4 mt-3">Admin Panel</h4>
    <ul class="nav nav-pills flex-column mb-auto" id="desktop-sidebar-nav">
        <li class="nav-item">
            <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <i class="fas fa-tachometer-alt me-2"></i> Dashboard
            </a>
        </li>
        <li>
            <a href="{{ route('admin.kelola-konten') }}" class="nav-link {{ request()->routeIs('admin.kelola-konten') ? 'active' : '' }}">
                <i class="fas fa-edit me-2"></i> Kelola Konten
            </a>
        </li>
        <li>
            <a href="{{ route('admin.clients.index') }}" class="nav-link {{ request()->routeIs('admin.clients.index') ? 'active' : '' }}">
                <i class="fas fa-users me-2"></i> Kelola Klien
            </a>
        </li>
        <li>
            <a href="{{ route('admin.contacts.index') }}" class="nav-link {{ request()->routeIs('admin.contacts.index') ? 'active' : '' }}">
                <i class="fas fa-envelope-open-text me-2"></i> Pesan Masuk
            </a>
        </li>
    </ul>
    <hr class="mt-auto">
</div>

<!-- Sidebar untuk Mobile (Offcanvas) -->
<div class="offcanvas offcanvas-start" data-bs-scroll="true" tabindex="-1" id="sidebarOffcanvas" aria-labelledby="sidebarOffcanvasLabel">
    <div class="offcanvas-header">
        <h5 class="offcanvas-title text-white" id="sidebarOffcanvasLabel">Admin Panel</h5>
        <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body d-flex flex-column p-3">
        <ul class="nav nav-pills flex-column mb-auto">
            <li class="nav-item">
                <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" data-bs-dismiss="offcanvas">
                    <i class="fas fa-tachometer-alt me-2"></i> Dashboard
                </a>
            </li>
            <li>
                <a href="{{ route('admin.kelola-konten') }}" class="nav-link {{ request()->routeIs('admin.kelola-konten') ? 'active' : '' }}" data-bs-dismiss="offcanvas">
                    <i class="fas fa-edit me-2"></i> Kelola Konten
                </a>
            </li>
            <li>
                <a href="{{ route('admin.clients.index') }}" class="nav-link {{ request()->routeIs('admin.clients.index') ? 'active' : '' }}" data-bs-dismiss="offcanvas">
                    <i class="fas fa-users me-2"></i> Kelola Klien
                </a>
            </li>
            <li>
                <a href="{{ route('admin.contacts.index') }}" class="nav-link {{ request()->routeIs('admin.contacts.index') ? 'active' : '' }}" data-bs-dismiss="offcanvas">
                    <i class="fas fa-envelope-open-text me-2"></i> Pesan Masuk
                </a>
            </li>
        </ul>
        <hr class="mt-auto">
    </div>
</div>
