@extends('layouts.admin')

@section('title', 'Kelola Wahana & Fasilitas — The Forest Island CMS')
@section('breadcrumb', 'Wahana & Fasilitas')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-4">
    <div>
        <h2 class="fw-bold text-dark mb-1">Kelola Wahana &amp; Fasilitas</h2>
        <p class="text-secondary mb-0">
            Sesuaikan narasi daya tarik, foto utama, highlight keunggulan, serta tag fasilitas pada seksi Alasan Berkunjung di beranda.
        </p>
    </div>
    <div class="d-flex align-items-center gap-2">
        <a href="{{ route('wahana.public') }}" target="_blank"
           class="btn btn-white bg-white border rounded-pill px-3 py-2 fw-semibold text-dark shadow-sm" style="font-size: 0.85rem;">
            <i class="bi bi-box-arrow-up-right me-1"></i> Lihat Tampilan di Website
        </a>
        <a href="{{ route('admin.wahana.create') }}"
           class="btn btn-forest rounded-pill px-4 py-2 fw-semibold shadow-sm" style="font-size: 0.85rem;">
            <i class="bi bi-plus-circle me-1"></i> Tambah Wahana &amp; Fasilitas Baru
        </a>
    </div>
</div>

@if (session('success'))
    <div class="alert alert-success alert-dismissible fade show rounded-4 border-0 shadow-sm mb-4" role="alert">
        <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="d-flex align-items-center gap-2 mb-3">
    <h5 class="fw-bold text-dark mb-0">{{ $wahanas->count() }} Kartu Daya Tarik Utama</h5>
    <span class="badge rounded-pill bg-success bg-opacity-10 text-success px-3 py-1 fw-semibold">
        {{ $wahanas->count() }} Terdaftar
    </span>
</div>

@php
    $urutanLabel = ['Pertama', 'Kedua', 'Ketiga', 'Keempat', 'Kelima', 'Keenam', 'Ketujuh', 'Kedelapan'];
@endphp

<div class="row g-4">
    @forelse ($wahanas as $index => $wahana)
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm rounded-4 h-100 p-4 bg-white">
                {{-- Header Kartu --}}
                <div class="d-flex align-items-center gap-2 mb-3">
                    <span class="rounded-circle d-inline-flex align-items-center justify-content-center text-white fw-bold"
                          style="width: 24px; height: 24px; background-color: var(--forest-dark); font-size: 0.75rem;">
                        {{ $index + 1 }}
                    </span>
                    <span class="fw-bold text-dark" style="font-size: 0.95rem;">
                        Kartu Unggulan {{ $urutanLabel[$index] ?? 'Ke-' . ($index + 1) }}
                    </span>
                </div>

                {{-- Foto Utama Wahana + Aksi Edit & Hapus --}}
                <div class="row g-3 align-items-center mb-3">
                    <div class="col-sm-6">
                        <div class="position-relative rounded-3 overflow-hidden border bg-light" style="height: 135px;">
                            <img src="{{ asset($wahana->foto ?? 'images/hero.jpg') }}"
                                 alt="{{ $wahana->judul }}"
                                 class="w-100 h-100" style="object-fit: cover;">
                            <span class="position-absolute bottom-0 start-0 m-2 badge bg-dark bg-opacity-75 fw-normal"
                                  style="font-size: 0.68rem;">
                                800x600 px
                            </span>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="fw-semibold text-dark small mb-1">Foto Utama Wahana</div>
                        <p class="text-muted mb-2" style="font-size: 0.78rem; line-height: 1.4;">
                            Format WEBP/JPG maksimal 1.2MB untuk kecepatan load.
                        </p>
                        <div class="d-flex align-items-center gap-2">
                            <a href="{{ route('admin.wahana.edit', $wahana->id) }}"
                               class="btn btn-sm btn-light border rounded-2 px-2 py-1 text-secondary" title="Edit Wahana">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form action="{{ route('admin.wahana.destroy', $wahana->id) }}" method="POST"
                                  onsubmit="return confirm('Yakin ingin menghapus wahana {{ $wahana->judul }}?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-light border rounded-2 px-2 py-1 text-danger" title="Hapus Wahana">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>

                {{-- Judul Wahana & Tagline Highlight --}}
                <div class="row g-3 mb-3">
                    <div class="col-sm-6">
                        <label class="form-label small fw-semibold text-secondary mb-1">Judul Wahana</label>
                        <div class="bg-light rounded-3 px-3 py-2 fw-bold text-dark text-truncate border">
                            {{ $wahana->judul }}
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <label class="form-label small fw-semibold text-secondary mb-1">Tagline Highlight</label>
                        <div class="bg-light rounded-3 px-3 py-2 fw-bold text-success text-uppercase text-truncate border"
                             style="font-size: 0.8rem; letter-spacing: 0.5px;">
                            {{ $wahana->tagline }}
                        </div>
                    </div>
                </div>

                {{-- Deskripsi Singkat --}}
                <div class="mb-3">
                    <label class="form-label small fw-semibold text-secondary mb-1">Deskripsi Singkat</label>
                    <div class="bg-light rounded-3 p-3 text-secondary border" style="font-size: 0.85rem; line-height: 1.5;">
                        {{ $wahana->deskripsi }}
                    </div>
                </div>

                {{-- Tag Fasilitas Sekitar --}}
                <div class="mt-auto">
                    <label class="form-label small fw-semibold text-secondary mb-2">Tag Fasilitas Sekitar</label>
                    <div class="d-flex flex-wrap align-items-center gap-2">
                        @foreach ($wahana->tags ?? [] as $tag)
                            <span class="badge rounded-pill bg-light text-dark border px-3 py-2 fw-medium" style="font-size: 0.78rem;">
                                <i class="bi bi-check2-circle text-success me-1"></i>{{ $tag }}
                            </span>
                        @endforeach
                        <a href="{{ route('admin.wahana.edit', $wahana->id) }}"
                           class="badge rounded-pill bg-success bg-opacity-10 text-success text-decoration-none px-3 py-2 fw-semibold"
                           style="font-size: 0.78rem;">
                            + Tambah Tag
                        </a>
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="card border-0 shadow-sm rounded-4 p-5 text-center bg-white">
                <i class="bi bi-water fs-1 text-muted mb-2"></i>
                <h5 class="fw-bold text-dark">Belum ada data Wahana &amp; Fasilitas</h5>
                <p class="text-muted small mb-3">Klik tombol "Tambah Wahana &amp; Fasilitas Baru" untuk mulai menambahkan.</p>
            </div>
        </div>
    @endforelse
</div>
@endsection 