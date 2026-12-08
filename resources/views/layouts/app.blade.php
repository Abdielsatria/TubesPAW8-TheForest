<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'The Forest Island Purwokerto')</title>

    {{-- Bootstrap 5.3 & Bootstrap Icons CDN --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        :root {
            --forest-dark: #174532;
            --forest-darker: #123F30;
            --wa-green: #25D366;
        }
        html { scroll-behavior: smooth; }
        body {
            background-color: #F8FAF9;
            color: #1e293b;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }
        .text-forest { color: var(--forest-dark) !important; }
        .bg-forest { background-color: var(--forest-dark) !important; }
        .btn-forest {
            background-color: var(--forest-dark);
            color: #fff;
            border: none;
        }
        .btn-forest:hover {
            background-color: var(--forest-darker);
            color: #fff;
        }
        .btn-wa {
            background-color: var(--wa-green);
            color: #fff;
            border: none;
        }
        .btn-wa:hover {
            background-color: #1ebe5d;
            color: #fff;
        }
        .btn-outline-forest {
            color: var(--forest-dark);
            border: 1px solid #a7f3d0;
            background-color: #ecfdf5;
        }
        .btn-outline-forest:hover {
            background-color: #d1fae5;
            color: var(--forest-darker);
        }
        .nav-link-custom {
            color: #475569;
            font-weight: 500;
            font-size: 0.9rem;
        }
        .nav-link-custom:hover, .nav-link-custom.active {
            color: var(--forest-dark);
            font-weight: 600;
        }
        .nav-link-custom:hover, .nav-link-custom.active {
            color: var(--forest-dark);
            font-weight: 600;
        }
        .footer-link {
            color: rgba(255, 255, 255, 0.65);
            text-decoration: none;
            transition: color 0.2s ease;
        }
        .footer-link:hover {
            color: #f8fafc;
        }
    </style>
</head>
<body>

    {{-- NAVBAR --}}
    <nav class="navbar navbar-expand-lg bg-white border-bottom sticky-top py-3">
        <div class="container">
            {{-- Logo --}}
            <a class="navbar-brand d-flex align-items-center gap-2" href="{{ route('home') }}">
                <img src="{{ asset('images/logo.png') }}" alt="Logo The Forest Island"
                     style="height: 44px; width: auto; object-fit: contain;">
                <div class="d-none d-sm-block">
                    <div class="fw-bold text-dark lh-1" style="font-size: 1rem;">The Forest Island</div>
                    <small class="text-muted text-uppercase" style="font-size: 0.65rem; letter-spacing: 2px;">Purwokerto</small>
                </div>
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav mx-auto gap-lg-3 my-3 my-lg-0">
                    <li class="nav-item">
                        <a class="nav-link nav-link-custom {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Beranda</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link nav-link-custom" href="{{ url('/wahana') }}">Wahana</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link nav-link-custom" href="{{ url('/promo') }}">Promo</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link nav-link-custom" href="{{ url('/galeri') }}">Galeri</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link nav-link-custom" href="{{ route('home') }}#lokasi">Lokasi &amp; Jam Buka</a>
                    </li>
                </ul>

                <div class="d-flex align-items-center gap-2">
                    <a href="{{ route('login') }}" class="btn btn-outline-forest rounded-pill px-3 py-2 fw-semibold" style="font-size: 0.78rem;">
                        LOGIN ADMIN
                    </a>
                    <a href="https://wa.me/6281234567890" target="_blank" class="btn btn-wa rounded-pill px-3 py-2 fw-semibold" style="font-size: 0.78rem;">
                        <i class="bi bi-whatsapp me-1"></i> HUBUNGI KAMI
                    </a>
                </div>
            </div>
        </div>
    </nav>

    {{-- KONTEN UTAMA --}}
    <main class="flex-grow-1">
        @yield('content')
    </main>

    {{-- FOOTER --}}
{{-- FOOTER --}}
    <footer class="bg-forest text-white mt-5 pt-5 pb-4">
        <div class="container">
            <div class="row g-4 pb-4">
                {{-- Kolom 1 --}}
                <div class="col-lg-4 col-md-6">
                    <div class="d-flex align-items-center gap-2 mb-3">
                        <img src="{{ asset('images/logo.png') }}" alt="Logo The Forest Island"
                             class="rounded-2 bg-white px-2 py-1" style="height: 42px; width: auto; object-fit: contain;">
                        <h5 class="fw-bold mb-0">The Forest Island</h5>
                    </div>
                    <p class="small text-white-50 mb-3">
                        Destinasi wisata kolam renang alami bernuansa pegunungan sejuk dengan pemandangan hutan yang asri dan memukau.
                    </p>
                    <div class="d-flex align-items-start gap-2 small">
                        <i class="bi bi-circle-fill text-success mt-1" style="font-size: 0.55rem;"></i>
                        <div>
                            Buka Setiap Hari: 07.00 - 16.00 WIB<br>
                            <span class="text-white-50">Jumat Tutup</span>
                        </div>
                    </div>
                </div>

                {{-- Kolom 2 --}}
                <div class="col-lg-2 col-md-6">
                    <h6 class="text-uppercase fw-bold small mb-3">Tautan Cepat</h6>
                    <ul class="list-unstyled small d-flex flex-column gap-2">
                        <li><a href="{{ route('home') }}" class="footer-link">Beranda</a></li>
                        <li><a href="{{ url('/wahana') }}" class="footer-link">Wahana &amp; Fasilitas</a></li>
                        <li><a href="{{ url('/promo') }}" class="footer-link">Promo Tiket</a></li>
                        <li><a href="{{ route('home') }}#lokasi" class="footer-link">Lokasi &amp; Jam Buka</a></li>
                        <li><a href="{{ url('/galeri') }}" class="footer-link">Galeri</a></li>
                    </ul>
                </div>

                {{-- Kolom 3 --}}
                <div class="col-lg-3 col-md-6">
                    <h6 class="text-uppercase fw-bold small mb-3">Sosial Media</h6>
                    <ul class="list-unstyled small d-flex flex-column gap-2">
                        <li>
                            <a href="https://instagram.com/theforestisland" target="_blank" class="footer-link">
                                <i class="bi bi-instagram me-2"></i>Instagram (@theforestisland)
                            </a>
                        </li>
                        <li>
                            <a href="https://tiktok.com/@the_forest_island" target="_blank" class="footer-link">
                                <i class="bi bi-tiktok me-2"></i>TikTok (@the_forest_island)
                            </a>
                        </li>
                    </ul>
                </div>

                {{-- Kolom 4 --}}
                <div class="col-lg-3 col-md-6">
                    <h6 class="text-uppercase fw-bold small mb-3">Alamat &amp; Reservasi</h6>
                    <p class="small text-white-50 mb-3">
                        Jl. Raya Baturaden No. Km. 6, Dusun I Pandak, Pandak, Kec. Baturaden, Kabupaten Banyumas, Jawa Tengah 53151
                    </p>
                    <a href="https://wa.me/6281234567890" target="_blank" class="btn btn-wa rounded-pill px-3 py-2 fw-semibold" style="font-size: 0.75rem;">
                        <i class="bi bi-whatsapp me-1"></i> HUBUNGI KAMI VIA WHATSAPP
                    </a>
                </div>
            </div>

            <div class="border-top border-white border-opacity-10 pt-3 text-center">
                <small class="text-white-50">&copy; 2026 TheForestIsland. Seluruh Hak Cipta Dilindungi.</small>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>