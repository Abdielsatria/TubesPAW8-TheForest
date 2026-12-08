@extends('layouts.app')

@section('title', 'Wahana & Fasilitas — The Forest Island Purwokerto')

@section('content')
<section class="py-5">
    <div class="container py-3">
        {{-- Header Seksi --}}
        <div class="text-center mb-5">
            <h1 class="fw-bold text-forest mb-2">Alasan Kamu Harus Berkunjung</h1>
            <p class="text-secondary">Jelajahi berbagai keseruan dan fasilitas favorit di sini.</p>
        </div>

        {{-- Grid 2x2 Kartu Wahana --}}
        <div class="row g-4">
            @forelse ($wahanas as $wahana)
                <div class="col-lg-6">
                    <div class="card border-0 shadow-sm rounded-4 p-4 h-100" style="background-color: #F4F5EF;">
                        <div class="row g-3 align-items-start">
                            {{-- Foto Kiri --}}
                            <div class="col-sm-5">
                                <div class="rounded-4 overflow-hidden shadow-sm" style="height: 175px;">
                                    <img src="{{ asset($wahana->foto ?? 'images/hero.jpg') }}"
                                         alt="{{ $wahana->judul }}"
                                         class="w-100 h-100" style="object-fit: cover;">
                                </div>
                            </div>

                            {{-- Konten Kanan --}}
                            <div class="col-sm-7">
                                <h5 class="fw-bold text-dark mb-1">{{ $wahana->judul }}</h5>
                                <div class="fw-bold text-uppercase mb-2"
                                     style="color: #16a34a; font-size: 0.72rem; letter-spacing: 0.6px;">
                                    {{ $wahana->tagline }}
                                </div>
                                <p class="text-secondary small mb-3" style="line-height: 1.55;">
                                    {{ $wahana->deskripsi }}
                                </p>

                                {{-- Tag Fasilitas --}}
                                @if (!empty($wahana->tags))
                                    <div class="d-flex flex-wrap align-items-center gap-2 text-muted" style="font-size: 0.76rem;">
                                        @foreach ($wahana->tags as $idx => $tag)
                                            @if ($idx > 0)
                                                <span>&bull;</span>
                                            @endif
                                            <span>
                                                <i class="bi bi-stars text-success me-1"></i>{{ $tag }}
                                            </span>
                                        @endforeach
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center py-5">
                    <p class="text-muted">Data wahana &amp; fasilitas belum tersedia.</p>
                </div>
            @endforelse
        </div>
    </div>
</section>
@endsection