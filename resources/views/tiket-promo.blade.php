@extends('layouts.app')

@section('title', 'Tiket & Promo - The Forest Island Purwokerto')

@section('content')
<style>
    .promo-page-wrapper {
        background-color: #f8faf9;
    }
    .promo-card {
        border: 1px solid #eef2f0;
        border-radius: 1rem;
        background: #ffffff;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
        overflow: hidden;
    }
    .promo-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 12px 24px rgba(18, 63, 48, 0.1) !important;
    }
    .promo-card-img-wrap {
        position: relative;
        width: 100%;
        height: 200px;
        background: linear-gradient(135deg, #123F30 0%, #1e6b52 100%);
        overflow: hidden;
    }
    .promo-card-wide .promo-card-img-wrap {
        height: 225px;
    }
    .promo-card-img-wrap img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }
    .promo-category {
        font-size: 0.72rem;
        font-weight: 700;
        letter-spacing: 0.06em;
        text-transform: uppercase;
        color: #0d9488;
    }
    .btn-forest-solid {
        background-color: #123F30;
        border-color: #123F30;
        color: #ffffff;
        font-weight: 600;
        font-size: 0.875rem;
        border-radius: 0.55rem;
        padding: 0.6rem 1rem;
    }
    .btn-forest-solid:hover {
        background-color: #1e6b52;
        border-color: #1e6b52;
        color: #ffffff;
    }
    .btn-forest-soft {
        background-color: #f1f5f3;
        border: 1px solid #e2e8e5;
        color: #1e293b;
        font-weight: 600;
        font-size: 0.875rem;
        border-radius: 0.55rem;
        padding: 0.6rem 1rem;
    }
    .btn-forest-soft:hover {
        background-color: #123F30;
        border-color: #123F30;
        color: #ffffff;
    }
    .cta-banner-forest {
        background: linear-gradient(135deg, #164e36 0%, #0f3826 100%);
        border-radius: 1.15rem;
    }
    .cta-banner-sub {
        color: rgba(255, 255, 255, 0.8);
        font-size: 0.95rem;
    }
    .btn-wa-bright {
        background-color: #22c55e;
        border-color: #22c55e;
        color: #ffffff;
        font-weight: 600;
        border-radius: 0.6rem;
        padding: 0.65rem 1.35rem;
    }
    .btn-wa-bright:hover {
        background-color: #16a34a;
        border-color: #16a34a;
        color: #ffffff;
    }
</style>

@php
    $waNumber = '6281234567890'; // Ganti dengan nomor WhatsApp admin The Forest Island
@endphp

<div class="promo-page-wrapper py-5">
    <div class="container">
        {{-- Header --}}
        <div class="text-center mb-5 pt-2">
            <h1 class="fw-bold text-dark mb-2 display-6">Tiket &amp; Promo</h1>
            <p class="text-muted mb-0">Klik "Pesan Sekarang" untuk langsung ke WhatsApp.</p>
        </div>

        {{-- Daftar Paket Tiket & Promo (Murni dari Database) --}}
        @if ($promos->isEmpty())
            <div class="text-center py-5 bg-white rounded-4 border shadow-sm">
                <i class="bi bi-ticket-perforated fs-1 text-muted d-block mb-2"></i>
                <h5 class="fw-bold text-dark">Belum Ada Paket Tersedia</h5>
                <p class="text-muted small mb-0">
                    Tambahkan data tiket &amp; promo melalui halaman Admin CMS agar tampil di sini.
                </p>
            </div>
        @else
            <div class="row g-4">
                @foreach ($promos as $index => $promo)
                    @php
                        $isWideCard = $promos->count() === 5 && $index >= 3;
                        $colClass = $isWideCard ? 'col-12 col-md-6' : 'col-12 col-md-6 col-lg-4';
                        $waMessage = rawurlencode("Halo Admin The Forest Island Purwokerto, saya ingin memesan paket *{$promo->title}* ({$promo->category}). Mohon info ketersediaannya.");
                    @endphp

                    <div class="{{ $colClass }}">
                        <div class="card promo-card shadow-sm h-100 {{ $isWideCard ? 'promo-card-wide' : '' }}">
                            <div class="promo-card-img-wrap">
                                <img src="{{ $promo->banner_url }}"
                                     data-fallback="{{ asset('images/hero.jpg') }}"
                                     alt="{{ $promo->title }}"
                                     onerror="this.onerror=null;this.src=this.dataset.fallback;">
                            </div>

                            <div class="card-body p-4 d-flex flex-column">
                                <div class="promo-category mb-1">
                                    {{ $promo->category }}
                                </div>

                                <h5 class="fw-bold text-dark mb-1">{{ $promo->title }}</h5>

                                @if (!empty($promo->subtitle))
                                    <p class="text-muted small mb-2">{{ $promo->subtitle }}</p>
                                @endif

                                <div class="my-2">
                                    <span class="fs-4 fw-bold text-dark">{{ $promo->price_label }}</span>
                                    @if (!empty($promo->unit_label))
                                        <span class="text-muted small">{{ $promo->unit_label }}</span>
                                    @endif
                                </div>

                                @if (!empty($promo->facility_list) && count($promo->facility_list) > 0)
                                    <ul class="list-unstyled small text-secondary my-2 flex-grow-1">
                                        @foreach ($promo->facility_list as $facility)
                                            <li class="mb-2 d-flex align-items-start gap-2">
                                                <i class="bi bi-check-circle-fill text-success mt-1"></i>
                                                <span>{{ $facility }}</span>
                                            </li>
                                        @endforeach
                                    </ul>
                                @else
                                    <div class="flex-grow-1"></div>
                                @endif

                                @if (!empty($promo->valid_until))
                                    <div class="small text-muted mb-3">
                                        <i class="bi bi-calendar-event me-1"></i>
                                        Berlaku s.d. {{ $promo->valid_until->translatedFormat('d M Y') }}
                                    </div>
                                @endif

                                <a href="https://wa.me/{{ $waNumber }}?text={{ $waMessage }}"
                                   target="_blank"
                                   rel="noopener"
                                   class="btn w-100 mt-auto {{ $index === 0 ? 'btn-forest-solid' : 'btn-forest-soft' }}">
                                    Pesan Sekarang
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif

        {{-- Banner CTA Bawah --}}
        @php
            $ctaWaMessage = rawurlencode("Halo Admin The Forest Island Purwokerto, saya ingin konsultasi & reservasi acara / sewa aula.");
        @endphp
        <div class="cta-banner-forest p-4 p-md-5 mt-5 text-white shadow-sm">
            <div class="row align-items-center g-4">
                <div class="col-lg-7">
                    <h3 class="fw-bold mb-2">Rencanakan Acara Anda Tanpa Ribet</h3>
                    <p class="cta-banner-sub mb-0">
                        Jangan sampai kehabisan tempat untuk acara spesial Anda.<br class="d-none d-md-inline">
                        Amankan slot sewa aula via WhatsApp sekarang.
                    </p>
                </div>
                <div class="col-lg-5 d-flex flex-wrap align-items-center justify-content-lg-end gap-3">
                    <a href="https://wa.me/{{ $waNumber }}?text={{ $ctaWaMessage }}"
                       target="_blank"
                       rel="noopener"
                       class="btn btn-wa-bright d-inline-flex align-items-center gap-2">
                        <i class="bi bi-whatsapp"></i>
                        <span>Hubungi Kami</span>
                    </a>

                    <a href="#"
                       onclick="window.scrollTo({ top: 0, behavior: 'smooth' }); return false;"
                       class="text-white text-decoration-none small fw-medium ms-2">
                        Lihat Paket Lagi <i class="bi bi-arrow-up"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection