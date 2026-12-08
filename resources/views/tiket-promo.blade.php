<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tiket &amp; Promo — The Forest Island Purwokerto</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root {
            --forest-dark: #123F30;
            --forest-accent: #1e6b52;
        }
        body {
            background-color: #f8faf9;
            color: #1e293b;
        }
        .hero-banner {
            background: linear-gradient(135deg, #123F30 0%, #1d5c47 100%);
            color: #ffffff;
        }
        .promo-card {
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        .promo-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 24px rgba(18, 63, 48, 0.12) !important;
        }
        .btn-forest {
            background-color: var(--forest-dark);
            color: #ffffff;
        }
        .btn-forest:hover {
            background-color: var(--forest-accent);
            color: #ffffff;
        }
        .text-forest { color: var(--forest-dark); }
    </style>
</head>
<body>

    {{-- Navbar Sederhana --}}
    <nav class="navbar navbar-expand-lg bg-white border-bottom sticky-top">
        <div class="container py-1">
            <a class="navbar-brand d-flex align-items-center gap-2 fw-bold text-forest" href="{{ route('home') }}">
                <img src="{{ asset('images/logo.png') }}" alt="Logo" style="height: 36px;">
                <span>The Forest Island</span>
            </a>
            <div class="d-flex gap-2">
                <a href="{{ route('home') }}" class="btn btn-outline-secondary btn-sm rounded-pill px-3">Beranda</a>
                <a href="{{ route('tiket-promo') }}" class="btn btn-forest btn-sm rounded-pill px-3">Tiket &amp; Promo</a>
            </div>
        </div>
    </nav>

    {{-- Header --}}
    <header class="hero-banner py-5">
        <div class="container py-2 text-center">
            <span class="badge rounded-pill bg-white text-forest px-3 py-2 mb-3 fw-semibold">
                <i class="bi bi-ticket-perforated me-1"></i> Info Harga &amp; Penawaran Resmi
            </span>
            <h1 class="fw-bold mb-2">Tiket Masuk &amp; Promo Spesial</h1>
            <p class="text-white-50 mx-auto mb-0" style="max-width: 600px;">
                Pilih paket kunjungan terbaik untuk liburan keluarga, rombongan, maupun akhir pekan di The Forest Island Purwokerto.
            </p>
        </div>
    </header>

    {{-- Daftar Paket Tiket & Promo --}}
    <main class="container py-5">
        @if ($promos->isEmpty())
            <div class="text-center py-5 bg-white rounded-4 shadow-sm">
                <i class="bi bi-ticket-perforated fs-1 text-muted d-block mb-2"></i>
                <h5 class="fw-bold">Belum Ada Paket Tersedia</h5>
                <p class="text-muted mb-0">Silakan cek kembali beberapa saat lagi untuk informasi harga tiket dan promo terbaru.</p>
            </div>
        @else
            <div class="row g-4">
                @foreach ($promos as $promo)
                    <div class="col-md-6 col-lg-4">
                        <div class="card promo-card h-100 border-0 shadow-sm rounded-4 overflow-hidden">
                            <div class="position-relative">
                                <img src="{{ $promo->banner_url }}" class="card-img-top" alt="{{ $promo->title }}"
                                     style="height: 200px; object-fit: cover;">
                                <span class="badge bg-white text-forest position-absolute top-0 start-0 m-3 px-3 py-2 rounded-pill shadow-sm">
                                    {{ $promo->category }}
                                </span>
                            </div>

                            <div class="card-body p-4 d-flex flex-column">
                                <h5 class="fw-bold text-dark mb-1">{{ $promo->title }}</h5>
                                @if ($promo->subtitle)
                                    <p class="text-muted small mb-3">{{ $promo->subtitle }}</p>
                                @endif

                                <div class="my-2 pb-3 border-bottom">
                                    <span class="fs-3 fw-bold text-forest">{{ $promo->price_label }}</span>
                                    <span class="text-muted small">{{ $promo->unit_label }}</span>
                                </div>

                                @if (count($promo->facility_list) > 0)
                                    <ul class="list-unstyled small text-secondary my-3 flex-grow-1">
                                        @foreach ($promo->facility_list as $item)
                                            <li class="mb-2 d-flex align-items-start gap-2">
                                                <i class="bi bi-check-circle-fill text-success mt-1"></i>
                                                <span>{{ $item }}</span>
                                            </li>
                                        @endforeach
                                    </ul>
                                @else
                                    <div class="flex-grow-1"></div>
                                @endif

                                <div class="pt-2 d-flex justify-content-between align-items-center small text-muted">
                                    <span>
                                        <i class="bi bi-calendar-event me-1"></i>
                                        {{ $promo->valid_until ? 'S.d. ' . $promo->valid_until->translatedFormat('d M Y') : 'Berlaku Setiap Hari' }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </main>

    <footer class="bg-white border-top py-4 mt-5">
        <div class="container text-center text-muted small">
            &copy; {{ date('Y') }} The Forest Island Purwokerto. Seluruh hak cipta dilindungi.
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>