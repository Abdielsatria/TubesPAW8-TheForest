@extends('layouts.admin')

@section('title', 'Dashboard — The Forest Island Purwokerto CMS')
@section('breadcrumb', 'The Forest Island Purwokerto')

@section('content')
<div class="rounded-4 p-4 p-lg-5 text-white shadow-sm mb-4"
     style="background: linear-gradient(135deg, #123F30 0%, #1b5e47 100%);">
    <div class="d-inline-flex align-items-center gap-2 px-3 py-1 rounded-pill mb-3 small"
         style="background-color: rgba(255, 255, 255, 0.12);">
        <i class="bi bi-calendar3"></i>
        <span>{{ now()->translatedFormat('l, d F Y') }}</span>
        <span>&bull;</span>
        <span class="text-success-emphasis bg-white bg-opacity-75 px-2 rounded-pill fw-semibold" style="font-size: 0.7rem;">
            Sistem Aktif
        </span>
    </div>

    <h1 class="fw-bold mb-2">Selamat Datang di Panel Kelola The Forest Island</h1>
    <p class="mb-0 text-white-50" style="max-width: 650px;">
        Kelola seluruh konten website wisata alam, paket tiket rekreasi, galeri suasana alam terbuka, serta akun administrator dengan teratur, cepat, dan efisien.
    </p>
</div>

{{-- Akses Cepat ke Halaman Publik --}}
<div class="d-flex justify-content-end">
    <a href="{{ route('home') }}" target="_blank" class="btn btn-light border rounded-3 small fw-semibold text-secondary">
        <i class="bi bi-box-arrow-up-right me-1"></i> Lihat Halaman Publik
    </a>
</div>
@endsection