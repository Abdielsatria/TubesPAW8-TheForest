@extends('layouts.admin')

@section('title', 'Manajemen Tiket & Promo — The Forest Island CMS')
@section('breadcrumb', 'Tiket & Promo')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <h4 class="fw-bold text-dark mb-1">Manajemen Tiket &amp; Promo</h4>
        <p class="text-muted small mb-0">Kelola harga tiket masuk reguler, paket keluarga, dan penawaran promo spesial.</p>
    </div>
    <a href="{{ route('admin.promo.create') }}" class="btn btn-forest px-3 py-2 rounded-3">
        <i class="bi bi-plus-lg me-1"></i> Tambah Tiket / Promo
    </a>
</div>

@if (session('success'))
    <div class="alert alert-success alert-dismissible fade show rounded-3 border-0 shadow-sm" role="alert">
        <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

@if (session('error'))
    <div class="alert alert-danger alert-dismissible fade show rounded-3 border-0 shadow-sm" role="alert">
        <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

{{-- Filter & Pencarian --}}
<div class="card border-0 shadow-sm rounded-4 mb-4">
    <div class="card-body p-3">
        <form action="{{ route('admin.promo.index') }}" method="GET" class="row g-2 align-items-center">
            <div class="col-md-5">
                <div class="input-group">
                    <span class="input-group-text bg-white border-end-0 text-muted"><i class="bi bi-search"></i></span>
                    <input type="text" name="search" value="{{ $search }}" class="form-control border-start-0"
                           placeholder="Cari nama paket, subjudul, atau harga...">
                </div>
            </div>
            <div class="col-md-4">
                <select name="category" class="form-select">
                    <option value="">Semua Kategori</option>
                    @foreach (['Tiket Reguler', 'Promo Spesial', 'Paket Keluarga', 'Paket Rombongan'] as $cat)
                        <option value="{{ $cat }}" {{ $category === $cat ? 'selected' : '' }}>{{ $cat }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-forest flex-grow-1">Filter</button>
                @if ($search || $category)
                    <a href="{{ route('admin.promo.index') }}" class="btn btn-outline-secondary">Reset</a>
                @endif
            </div>
        </form>
    </div>
</div>

{{-- Tabel Data --}}
<div class="card border-0 shadow-sm rounded-4 overflow-hidden">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="bg-light text-secondary small text-uppercase">
                <tr>
                    <th class="ps-4 py-3">Banner &amp; Nama Paket</th>
                    <th class="py-3">Kategori</th>
                    <th class="py-3">Harga</th>
                    <th class="py-3">Berlaku Hingga</th>
                    <th class="py-3">Status</th>
                    <th class="pe-4 py-3 text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($promos as $promo)
                    <tr>
                        <td class="ps-4 py-3">
                            <div class="d-flex align-items-center gap-3">
                                <img src="{{ $promo->banner_url }}" alt="{{ $promo->title }}"
                                     class="rounded-3 border" style="width: 64px; height: 48px; object-fit: cover;">
                                <div>
                                    <div class="fw-semibold text-dark">{{ $promo->title }}</div>
                                    @if ($promo->subtitle)
                                        <small class="text-muted d-block">{{ $promo->subtitle }}</small>
                                    @endif
                                </div>
                            </div>
                        </td>
                        <td>
                            <span class="badge rounded-pill bg-success bg-opacity-10 text-forest px-3 py-2">
                                {{ $promo->category }}
                            </span>
                        </td>
                        <td>
                            <span class="fw-bold text-dark">{{ $promo->price_label }}</span>
                            <small class="text-muted">{{ $promo->unit_label }}</small>
                        </td>
                        <td class="small text-secondary">
                            {{ $promo->valid_until ? $promo->valid_until->translatedFormat('d M Y') : 'Setiap Hari / Tanpa Batas' }}
                        </td>
                        <td>
                            @if ($promo->is_active)
                                <span class="badge rounded-pill bg-success bg-opacity-10 text-success px-3 py-1">Aktif</span>
                            @else
                                <span class="badge rounded-pill bg-secondary bg-opacity-10 text-secondary px-3 py-1">Nonaktif</span>
                            @endif
                        </td>
                        <td class="pe-4 text-end">
                            <div class="d-inline-flex gap-1">
                                <a href="{{ route('admin.promo.edit', $promo) }}"
                                   class="btn btn-sm btn-outline-primary rounded-2" title="Edit">
                                    <i class="bi bi-pencil-square"></i>
                                </a>
                                <form action="{{ route('admin.promo.destroy', $promo) }}" method="POST"
                                      onsubmit="return confirm('Yakin ingin menghapus paket {{ $promo->title }}?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger rounded-2" title="Hapus">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-5 text-muted">
                            <i class="bi bi-ticket-perforated fs-1 d-block mb-2 opacity-50"></i>
                            Belum ada data tiket atau promo. Klik <strong>Tambah Tiket / Promo</strong> untuk mulai membuat.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($promos->hasPages())
        <div class="card-footer bg-white border-top py-3 px-4">
            {{ $promos->links() }}
        </div>
    @endif
</div>
@endsection
