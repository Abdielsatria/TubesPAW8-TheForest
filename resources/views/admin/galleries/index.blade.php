@extends('layouts.admin')

@section('title', 'Kelola Galeri Foto Resort — The Forest Island CMS')
@section('breadcrumb', 'Galeri Foto')

@section('content')
<div class="container-fluid px-0">
    {{-- Header Halaman --}}
    <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-4">
        <div>
            <h1 class="h3 fw-bold text-dark mb-1">Kelola Galeri Foto Resort</h1>
            <p class="text-secondary mb-0">
                Atur foto suasana dan tampilan galeri untuk pengunjung web The Forest Island Purwokerto.
            </p>
        </div>
        <a href="{{ route('admin.galleries.create') }}" class="btn btn-forest rounded-3 px-4 py-2 d-inline-flex align-items-center gap-2">
            <i class="bi bi-plus-lg"></i>
            <span>Unggah Foto Baru</span>
        </a>
    </div>

    {{-- Notifikasi Sukses --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show rounded-3 border-0 shadow-sm mb-4" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
    @endif

    {{-- Banner Status Galeri --}}
    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body p-3 p-md-4 d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div class="d-flex align-items-center gap-3">
                <div class="rounded-circle d-flex align-items-center justify-content-center bg-success bg-opacity-10 text-success"
                     style="width: 42px; height: 42px;">
                    <i class="bi bi-check2-circle fs-5"></i>
                </div>
                <div>
                    <div class="fw-semibold text-dark">
                        {{ $galleries->count() }} foto galeri tersedia &amp; aktif di website
                    </div>
                    <small class="text-secondary">
                        Terhubung langsung dengan tampilan publik dan endpoint API <code>/api/galeri</code>
                    </small>
                </div>
            </div>

            <div class="d-flex align-items-center gap-2">
                <span class="badge rounded-pill bg-success bg-opacity-10 text-success px-3 py-2">
                    Galeri Aktif
                </span>
                <a href="{{ route('galeri.index') }}" target="_blank" class="btn btn-outline-secondary btn-sm rounded-3 px-3 py-2">
                    Lihat Web <i class="bi bi-arrow-up-right ms-1"></i>
                </a>
            </div>
        </div>
    </div>

    {{-- Daftar Kartu Galeri --}}
    @if($galleries->isEmpty())
        <div class="card border-0 shadow-sm rounded-4 text-center py-5 px-4">
            <div class="card-body">
                <div class="rounded-circle bg-light d-inline-flex align-items-center justify-content-center mb-3"
                     style="width: 64px; height: 64px;">
                    <i class="bi bi-images fs-2 text-secondary"></i>
                </div>
                <h5 class="fw-bold text-dark">Belum Ada Foto Galeri</h5>
                <p class="text-secondary mb-4">
                    Mulai tambahkan foto suasana resort untuk ditampilkan pada halaman galeri pengunjung.
                </p>
                <a href="{{ route('admin.galleries.create') }}" class="btn btn-forest rounded-3 px-4 py-2">
                    <i class="bi bi-plus-lg me-1"></i> Unggah Foto Pertama
                </a>
            </div>
        </div>
    @else
        <div class="row g-4">
            @foreach($galleries as $gallery)
                <div class="col-12 col-sm-6 col-xl-3">
                    <div class="card border-0 shadow-sm rounded-4 h-100 overflow-hidden">
                        <div class="position-relative bg-light" style="height: 210px;">
                            <img src="{{ $gallery->image_url }}"
                                 alt="{{ $gallery->title }}"
                                 class="w-100 h-100 object-fit-cover">

                            <div class="position-absolute top-0 end-0 p-2 d-flex gap-1">
                                <a href="{{ route('admin.galleries.edit', $gallery) }}"
                                   class="btn btn-light btn-sm rounded-circle shadow-sm d-flex align-items-center justify-content-center"
                                   style="width: 34px; height: 34px;"
                                   title="Edit Foto">
                                    <i class="bi bi-pencil text-dark"></i>
                                </a>

                                <form action="{{ route('admin.galleries.destroy', $gallery) }}"
                                      method="POST"
                                      onsubmit="return confirm('Yakin ingin menghapus foto &quot;{{ addslashes($gallery->title) }}&quot;?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="btn btn-light btn-sm rounded-circle shadow-sm d-flex align-items-center justify-content-center"
                                            style="width: 34px; height: 34px;"
                                            title="Hapus Foto">
                                        <i class="bi bi-trash text-danger"></i>
                                    </button>
                                </form>
                            </div>
                        </div>

                        <div class="card-body p-3 d-flex flex-column gap-2">
                            <div>
                                <div class="text-muted mb-1" style="font-size: 0.75rem;">Judul Foto</div>
                                <div class="bg-light border rounded-3 px-3 py-2 fw-semibold text-dark small">
                                    {{ $gallery->title }}
                                </div>
                            </div>

                            <div>
                                <div class="text-muted mb-1" style="font-size: 0.75rem;">Deskripsi</div>
                                <div class="bg-light border rounded-3 px-3 py-2 text-secondary small">
                                    {{ $gallery->description }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection