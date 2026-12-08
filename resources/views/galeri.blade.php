@extends('layouts.app')

@section('title', 'Galeri Foto — The Forest Island Purwokerto')

@section('content')
<div class="container py-5">
    {{-- Header Halaman Publik --}}
    <div class="text-center max-w-2xl mx-auto mb-5">
        <span class="badge rounded-pill bg-success bg-opacity-10 text-forest px-3 py-2 mb-2 fw-semibold">
            Galeri Wisata
        </span>
        <h1 class="display-6 fw-bold text-dark mb-2">Galeri Foto The Forest Island</h1>
        <p class="text-secondary mb-0">
            Intip suasana asri, area wisata, dan momen seru di The Forest Island Purwokerto.
        </p>
    </div>

    {{-- Grid Foto Galeri --}}
    @if($galleries->isEmpty())
        <div class="card border-0 shadow-sm rounded-4 text-center py-5 px-4">
            <div class="card-body">
                <i class="bi bi-images fs-1 text-secondary mb-3 d-block"></i>
                <h5 class="fw-bold text-dark">Belum Ada Foto Galeri</h5>
                <p class="text-secondary mb-0">
                    Foto-foto galeri wisata akan segera tampil di halaman ini.
                </p>
            </div>
        </div>
    @else
        <div class="row g-4">
            @foreach($galleries as $gallery)
                <div class="col-12 col-sm-6 col-lg-4">
                    <div class="card border-0 shadow-sm rounded-4 h-100 overflow-hidden gallery-card"
                         style="cursor: pointer;"
                         data-bs-toggle="modal"
                         data-bs-target="#galleryDetailModal"
                         data-title="{{ $gallery->title }}"
                         data-description="{{ $gallery->description }}"
                         data-image="{{ $gallery->image_url }}">
                        <div class="bg-light overflow-hidden" style="height: 240px;">
                            <img src="{{ $gallery->image_url }}"
                                 alt="{{ $gallery->title }}"
                                 class="w-100 h-100 object-fit-cover">
                        </div>
                        <div class="card-body p-4">
                            <h5 class="fw-bold text-dark mb-2">{{ $gallery->title }}</h5>
                            <p class="text-secondary small mb-0">{{ $gallery->description }}</p>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>

{{-- Modal Detail Foto --}}
<div class="modal fade" id="galleryDetailModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 rounded-4 overflow-hidden">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold text-dark" id="modalGalleryTitle">Detail Foto</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body p-4">
                <div class="bg-light rounded-3 overflow-hidden mb-3 text-center">
                    <img id="modalGalleryImage"
                         src=""
                         alt=""
                         class="img-fluid w-100"
                         style="max-height: 460px; object-fit: cover;">
                </div>
                <p id="modalGalleryDescription" class="text-secondary mb-0"></p>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const galleryModal = document.getElementById('galleryDetailModal');
    if (galleryModal) {
        galleryModal.addEventListener('show.bs.modal', function (event) {
            const trigger = event.relatedTarget;
            if (!trigger) return;

            document.getElementById('modalGalleryTitle').textContent = trigger.getAttribute('data-title') || '';
            document.getElementById('modalGalleryDescription').textContent = trigger.getAttribute('data-description') || '';

            const imgEl = document.getElementById('modalGalleryImage');
            imgEl.src = trigger.getAttribute('data-image') || '';
            imgEl.alt = trigger.getAttribute('data-title') || '';
        });
    }
</script>
@endpush