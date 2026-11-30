<!-- Sidebar -->
<aside class="app-sidebar bg-body-secondary shadow" data-bs-theme="dark">
    <div class="sidebar-brand">
        <a href="{{ route('dashboard') }}" class="brand-link">
            <img
                src="{{ asset('adminlte/assets/img/AdminLTELogo.png') }}"
                alt="AdminLTE Logo"
                class="brand-image opacity-75 shadow"
            />
            <span class="brand-text fw-light">CRUD LARAVEL</span>
        </a>
    </div>

    <div class="sidebar-wrapper">
        <nav class="mt-2" aria-label="Main navigation">
            <ul
                class="nav sidebar-menu flex-column"
                data-lte-toggle="treeview"
                data-accordion="false"
                id="navigation"
            >
                <li class="nav-item">
                    <a
                        href="{{ route('dashboard') }}"
                        class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}"
                    >
                        <i class="nav-icon bi bi-speedometer2"></i>
                        <p>Dashboard</p>
                    </a>
                </li>
                <li class="nav-header">MASTER DATA</li>
                <li class="nav-item">
                    <a
                        href="{{ route('mahasiswa.index') }}"
                        class="nav-link {{ request()->routeIs('mahasiswa.*') ? 'active' : '' }}"
                    >
                        <i class="nav-icon bi bi-people-fill"></i>
                        <p>Mahasiswa</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a
                        href="{{ route('prodi.index') }}"
                        class="nav-link {{ request()->routeIs('prodi.*') ? 'active' : '' }}"
                    >
                        <i class="nav-icon bi bi-mortarboard-fill"></i>
                        <p>Program Studi</p>
                    </a>
                </li>
            </ul>
        </nav>
    </div>
</aside>
