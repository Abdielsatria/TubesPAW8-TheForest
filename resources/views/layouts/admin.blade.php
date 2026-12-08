<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard — The Forest Island CMS')</title>

    {{-- Bootstrap 5.3 & Bootstrap Icons CDN --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        :root {
            --forest-dark: #123F30;
            --forest-hover: #0d2f24;
        }
        body {
            background-color: #F8FAF9;
            color: #1e293b;
            min-height: 100vh;
        }
        .sidebar {
            width: 260px;
            min-height: 100vh;
            background-color: #ffffff;
            border-right: 1px solid #e2e8f0;
            position: fixed;
            top: 0;
            left: 0;
            display: flex;
            flex-direction: column;
            z-index: 1000;
        }
        .main-wrapper {
            margin-left: 260px;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        .sidebar-section-title {
            font-size: 0.7rem;
            font-weight: 700;
            letter-spacing: 0.08em;
            color: #94a3b8;
            text-transform: uppercase;
            padding: 0 1rem;
            margin-top: 1.25rem;
            margin-bottom: 0.5rem;
        }
        .sidebar-link {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.65rem 1rem;
            margin: 0.15rem 0.75rem;
            border-radius: 0.65rem;
            color: #475569;
            text-decoration: none;
            font-size: 0.9rem;
            font-weight: 500;
            transition: all 0.15s ease;
        }
        .sidebar-link:hover {
            background-color: #f1f5f9;
            color: var(--forest-dark);
        }
        .sidebar-link.active {
            background-color: var(--forest-dark);
            color: #ffffff !important;
            font-weight: 600;
        }
        .btn-forest {
            background-color: var(--forest-dark);
            color: #ffffff;
            border: none;
        }
        .btn-forest:hover {
            background-color: var(--forest-hover);
            color: #ffffff;
        }
        .text-forest { color: var(--forest-dark) !important; }
        .topbar {
            height: 70px;
            background-color: #ffffff;
            border-bottom: 1px solid #e2e8f0;
        }
        @media (max-width: 991.98px) {
            .sidebar {
                position: static;
                width: 100%;
                min-height: auto;
            }
            .main-wrapper {
                margin-left: 0;
            }
        }
    </style>
</head>
<body>

    {{-- SIDEBAR KIRI --}}
    <aside class="sidebar">
        {{-- Logo CMS --}}
        <div class="p-3 border-bottom d-flex align-items-center gap-2" style="height: 70px;">
            <img src="{{ asset('images/logo.png') }}" alt="Logo"
                 style="height: 36px; width: auto; object-fit: contain;">
            <div>
                <div class="fw-bold text-dark lh-1" style="font-size: 0.9rem;">The Forest Island</div>
                <small class="text-muted text-uppercase" style="font-size: 0.62rem; letter-spacing: 1px;">Purwokerto CMS</small>
            </div>
        </div>

        {{-- Menu Navigasi --}}
        <div class="flex-grow-1 py-2 overflow-auto">
            <div class="sidebar-section-title">Utama</div>
            <a href="{{ route('admin.dashboard') }}"
               class="sidebar-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <i class="bi bi-grid"></i>
                <span>Dashboard</span>
            </a>

            <div class="sidebar-section-title d-flex justify-content-between align-items-center">
                <span>Konten Web</span>
                <span class="badge rounded-pill bg-success bg-opacity-10 text-success" style="font-size: 0.6rem;">Modular</span>
            </div>
            <a href="{{ url('/admin/promo') }}"
               class="sidebar-link {{ request()->is('admin/promo*') ? 'active' : '' }}">
                <i class="bi bi-ticket-perforated"></i>
                <span>Tiket &amp; Promo</span>
            </a>
            <a href="{{ route('admin.galleries.index') }}"
               class="sidebar-link {{ request()->routeIs('admin.galleries.*') ? 'active' : '' }}">
                <i class="bi bi-images"></i>
                <span>Galeri Foto</span>
            </a>

            <div class="sidebar-section-title">Operasional</div>
            <a href="{{ url('/admin/wahana') }}"
               class="sidebar-link {{ request()->is('admin/wahana*') ? 'active' : '' }}">
                <i class="bi bi-water"></i>
                <span>Wahana &amp; Fasilitas</span>
            </a>
            <a href="{{ Route::has('admin.users.index') ? route('admin.users.index') : '#' }}"
               class="sidebar-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                <i class="bi bi-gear"></i>
                <span>Manajemen Admin</span>
            </a>
        </div>

        {{-- Footer Sidebar: Profil & Tombol Logout --}}
        <div class="p-3 border-top">
            <div class="d-flex align-items-center justify-content-between bg-light rounded-3 p-2 border">
                <div class="d-flex align-items-center gap-2 overflow-hidden">
                    <div class="rounded-circle d-flex align-items-center justify-content-center text-white fw-bold shrink-0"
                         style="width: 34px; height: 34px; background-color: var(--forest-dark); font-size: 0.8rem;">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </div>
                    <div class="text-truncate">
                        <div class="fw-semibold text-dark text-truncate" style="font-size: 0.8rem;">{{ auth()->user()->name }}</div>
                        <small class="text-success d-flex align-items-center gap-1" style="font-size: 0.7rem;">
                            <i class="bi bi-circle-fill" style="font-size: 0.4rem;"></i> Online
                        </small>
                    </div>
                </div>

                <form action="{{ route('logout') }}" method="POST" class="m-0">
                    @csrf
                    <button type="submit" class="btn btn-sm btn-link text-secondary p-1" title="Keluar (Logout)">
                        <i class="bi bi-box-arrow-right fs-5"></i>
                    </button>
                </form>
            </div>
        </div>
    </aside>

    {{-- AREA KANAN (TOPBAR + KONTEN) --}}
    <div class="main-wrapper">
        {{-- Topbar --}}
        <header class="topbar px-4 d-flex align-items-center justify-content-between sticky-top">
            <div class="small text-secondary d-flex align-items-center gap-2">
                <i class="bi bi-grid-1x2"></i>
                <span>CMS</span>
                <span>&rsaquo;</span>
                <span class="fw-semibold text-dark">@yield('breadcrumb', 'Dashboard')</span>
            </div>

            <div class="d-flex align-items-center gap-3">
                <span class="badge rounded-pill bg-success bg-opacity-10 text-success px-3 py-2 d-none sm:inline-block" style="font-size: 0.72rem;">
                    <i class="bi bi-circle-fill me-1" style="font-size: 0.45rem;"></i> Sistem Aktif
                </span>
                <div class="text-end d-none d-sm-block">
                    <div class="fw-bold text-dark lh-1" style="font-size: 0.85rem;">{{ auth()->user()->name }}</div>
                    <small class="text-muted" style="font-size: 0.72rem;">{{ auth()->user()->role }}</small>
                </div>
                <div class="rounded-circle d-flex align-items-center justify-content-center fw-bold text-forest bg-success bg-opacity-10"
                     style="width: 38px; height: 38px; font-size: 0.85rem;">
                    {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
                </div>
            </div>
        </header>

        {{-- Konten Halaman --}}
        <main class="p-4 flex-grow-1">
            @yield('content')
        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>