@extends('layouts.admin')

@section('title', 'Tambah Wahana & Fasilitas — The Forest Island CMS')
@section('breadcrumb', 'Tambah Wahana')

@section('content')
<div class="mb-4">
    <a href="{{ route('admin.wahana.index') }}" class="text-decoration-none text-secondary fw-medium small d-inline-flex align-items-center gap-1 mb-2">
        <i class="bi bi-arrow-left"></i> Kembali ke Wahana &amp; Fasilitas
    </a>
    <h2 class="fw-bold text-dark mb-0">Tambah Wahana &amp; Fasilitas</h2>
</div>

@if ($errors->any())
    <div class="alert alert-danger rounded-4 border-0 shadow-sm mb-4">
        <ul class="mb-0 small">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="card border-0 shadow-sm rounded-4 p-4 p-md-5 bg-white">
    <form action="{{ route('admin.wahana.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        {{-- Upload Foto Utama Wahana --}}
        <div class="mb-4">
            <label class="form-label fw-bold text-dark">Foto Utama Wahana</label>
            <div id="dropzone" class="border border-2 border-dashed rounded-4 p-5 text-center bg-light position-relative"
                 style="border-color: #cbd5e1 !important; cursor: pointer;">
                <input type="file" name="foto" id="fotoInput" accept=".webp,.jpg,.jpeg,.png" class="d-none" required>

                <div id="previewContainer" class="d-none mb-3">
                    <img id="fotoPreview" src="#" alt="Preview" class="rounded-3 shadow-sm" style="max-height: 200px; object-fit: cover;">
                </div>

                <div id="uploadPlaceholder">
                    <div class="rounded-3 d-inline-flex align-items-center justify-content-center bg-success bg-opacity-10 text-success mb-3"
                         style="width: 48px; height: 48px;">
                        <i class="bi bi-camera fs-4"></i>
                    </div>
                    <div class="fw-semibold text-dark mb-1">
                        Tarik &amp; lepas foto utama wahana ke sini atau klik untuk memilih file
                    </div>
                    <div class="text-muted small mb-3">
                        Format WEBP/JPG maksimal 1.2MB (rekomendasi 800&times;600 px)
                    </div>
                </div>

                <button type="button" onclick="document.getElementById('fotoInput').click()"
                        class="btn btn-white bg-white border rounded-3 px-3 py-2 fw-semibold small shadow-sm">
                    <i class="bi bi-image me-1"></i> Pilih File Foto
                </button>
            </div>
        </div>

        {{-- Judul & Tagline --}}
        <div class="row g-4 mb-4">
            <div class="col-md-6">
                <label for="judul" class="form-label fw-bold text-dark">Judul Wahana</label>
                <input type="text" name="judul" id="judul" value="{{ old('judul') }}"
                       class="form-control bg-light border-0 rounded-3 py-2 px-3"
                       placeholder="Contoh: Air Pegunungan Alami" required>
            </div>
            <div class="col-md-6">
                <label for="tagline" class="form-label fw-bold text-dark">Tagline Highlight</label>
                <input type="text" name="tagline" id="tagline" value="{{ old('tagline') }}"
                       class="form-control bg-light border-0 rounded-3 py-2 px-3"
                       placeholder="Contoh: SEGAR & MENENANGKAN" required>
            </div>
        </div>

        {{-- Deskripsi Singkat --}}
        <div class="mb-4">
            <label for="deskripsi" class="form-label fw-bold text-dark">Deskripsi Singkat</label>
            <textarea name="deskripsi" id="deskripsi" rows="4"
                      class="form-control bg-light border-0 rounded-3 p-3"
                      placeholder="Tuliskan narasi singkat daya tarik wahana..." required>{{ old('deskripsi') }}</textarea>
        </div>

        {{-- Tag Fasilitas Sekitar --}}
        <div class="mb-5">
            <label class="form-label fw-bold text-dark">Tag Fasilitas Sekitar</label>
            <div class="bg-light rounded-3 p-3 d-flex flex-wrap align-items-center gap-2" id="tagContainer">
                @foreach (old('tags', ['Air Dingin Alami', 'Taman Bermain Kolam']) as $tag)
                    <span class="badge rounded-pill bg-white text-dark border px-3 py-2 d-inline-flex align-items-center gap-2 fw-medium">
                        <span>{{ $tag }}</span>
                        <input type="hidden" name="tags[]" value="{{ $tag }}">
                        <button type="button" class="btn-close" style="font-size: 0.6rem;" onclick="this.parentElement.remove()"></button>
                    </span>
                @endforeach

                <div class="d-inline-flex align-items-center gap-1" id="addTagWrapper">
                    <input type="text" id="newTagInput" class="form-control form-control-sm rounded-pill px-3 d-none"
                           placeholder="Nama tag..." style="width: 160px;">
                    <button type="button" id="btnShowTagInput"
                            class="btn btn-sm rounded-pill bg-success bg-opacity-10 text-success fw-semibold px-3">
                        + Tambah Tag
                    </button>
                </div>
            </div>
        </div>

        {{-- Tombol Aksi --}}
        <div class="d-flex justify-content-end gap-2">
            <a href="{{ route('admin.wahana.index') }}" class="btn btn-light rounded-pill px-4 py-2 fw-semibold">
                Batal
            </a>
            <button type="submit" class="btn btn-forest rounded-pill px-4 py-2 fw-semibold">
                <i class="bi bi-floppy me-1"></i> Simpan Wahana
            </button>
        </div>
    </form>
</div>

<script>
    const fotoInput = document.getElementById('fotoInput');
    const previewContainer = document.getElementById('previewContainer');
    const fotoPreview = document.getElementById('fotoPreview');
    const dropzone = document.getElementById('dropzone');

    fotoInput.addEventListener('change', function () {
        if (this.files && this.files[0]) {
            const reader = new FileReader();
            reader.onload = e => {
                fotoPreview.src = e.target.result;
                previewContainer.classList.remove('d-none');
            };
            reader.readAsDataURL(this.files[0]);
        }
    });

    dropzone.addEventListener('dragover', e => {
        e.preventDefault();
        dropzone.classList.add('border-success');
    });
    dropzone.addEventListener('dragleave', () => dropzone.classList.remove('border-success'));
    dropzone.addEventListener('drop', e => {
        e.preventDefault();
        dropzone.classList.remove('border-success');
        if (e.dataTransfer.files.length) {
            fotoInput.files = e.dataTransfer.files;
            fotoInput.dispatchEvent(new Event('change'));
        }
    });

    const btnShowTag = document.getElementById('btnShowTagInput');
    const newTagInput = document.getElementById('newTagInput');
    const addTagWrapper = document.getElementById('addTagWrapper');

    function appendTag(val) {
        const clean = val.trim();
        if (!clean) return;
        const badge = document.createElement('span');
        badge.className = 'badge rounded-pill bg-white text-dark border px-3 py-2 d-inline-flex align-items-center gap-2 fw-medium';
        badge.innerHTML = `<span>${clean}</span><input type="hidden" name="tags[]" value="${clean}"><button type="button" class="btn-close" style="font-size: 0.6rem;" onclick="this.parentElement.remove()"></button>`;
        addTagWrapper.before(badge);
    }

    btnShowTag.addEventListener('click', () => {
        if (newTagInput.classList.contains('d-none')) {
            newTagInput.classList.remove('d-none');
            newTagInput.focus();
        } else {
            appendTag(newTagInput.value);
            newTagInput.value = '';
            newTagInput.classList.add('d-none');
        }
    });

    newTagInput.addEventListener('keydown', e => {
        if (e.key === 'Enter') {
            e.preventDefault();
            appendTag(newTagInput.value);
            newTagInput.value = '';
            newTagInput.classList.add('d-none');
        }
    });
</script>
@endsection