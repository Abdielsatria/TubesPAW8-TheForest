@extends('layouts.admin')

@section('title', 'Unggah Foto Baru — The Forest Island CMS')
@section('breadcrumb', 'Galeri Foto › Unggah Foto Baru')

@section('content')
<div class="container-fluid px-0">
    <div class="mb-3">
        <a href="{{ route('admin.galleries.index') }}" class="text-decoration-none text-secondary small d-inline-flex align-items-center gap-1">
            <i class="bi bi-arrow-left"></i>
            <span>Kembali ke Galeri Foto</span>
        </a>
    </div>

    <h1 class="h2 fw-bold text-dark mb-4">Unggah Foto Baru</h1>

    <div class="card border-0 shadow-sm rounded-4" style="max-width: 780px;">
        <div class="card-body p-4 p-md-5">
            <form action="{{ route('admin.galleries.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                {{-- Upload Foto --}}
                <div class="mb-4">
                    <label class="form-label fw-semibold text-dark">Tambah Foto</label>

                    <label for="imageInput"
                           id="dropZone"
                           class="d-block rounded-4 p-4 p-md-5 text-center border border-2 border-dashed bg-light"
                           style="cursor: pointer; border-color: #cbd5e1 !important;">
                        <div id="previewContainer" class="d-none mb-3">
                            <img id="imagePreview"
                                 src=""
                                 alt="Preview Foto"
                                 class="img-fluid rounded-3 shadow-sm mx-auto"
                                 style="max-height: 240px; object-fit: cover;">
                        </div>

                        <div id="placeholderContent">
                            <div class="rounded-circle bg-success bg-opacity-10 text-success d-inline-flex align-items-center justify-content-center mb-3"
                                 style="width: 56px; height: 56px;">
                                <i class="bi bi-camera fs-3"></i>
                            </div>
                            <div class="fw-semibold text-dark mb-1">
                                Tarik &amp; lepas foto ke sini atau klik untuk pilih file
                            </div>
                            <div class="text-secondary small mb-3">
                                Format yang didukung: JPG, PNG, atau WEBP (Maks. 5MB)
                            </div>
                        </div>

                        <span class="btn btn-white bg-white border rounded-3 px-4 py-2 fw-medium text-dark shadow-2xs">
                            <i class="bi bi-upload me-2"></i>Pilih File Foto
                        </span>
                    </label>

                    <input type="file"
                           name="image"
                           id="imageInput"
                           accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                           class="d-none @error('image') is-invalid @enderror">

                    @error('image')
                        <div class="text-danger small mt-2">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Judul Foto --}}
                <div class="mb-4">
                    <label for="title" class="form-label fw-semibold text-dark">Judul Foto</label>
                    <input type="text"
                           name="title"
                           id="title"
                           value="{{ old('title') }}"
                           placeholder="Contoh: Kolam Anak, Outdoor Luas..."
                           class="form-control form-control-lg bg-light border-0 rounded-3 fs-6 @error('title') is-invalid @enderror"
                           required>
                    @error('title')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Deskripsi --}}
                <div class="mb-4">
                    <label for="description" class="form-label fw-semibold text-dark">Deskripsi</label>
                    <textarea name="description"
                              id="description"
                              rows="4"
                              placeholder="Tuliskan deskripsi singkat foto..."
                              class="form-control bg-light border-0 rounded-3 @error('description') is-invalid @enderror"
                              required>{{ old('description') }}</textarea>
                    @error('description')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Tombol Aksi --}}
                <div class="d-flex justify-content-end align-items-center gap-2 pt-2">
                    <a href="{{ route('admin.galleries.index') }}" class="btn btn-light px-4 py-2 rounded-3 fw-medium">
                        Batal
                    </a>
                    <button type="submit" class="btn btn-forest px-4 py-2 rounded-3 fw-medium d-inline-flex align-items-center gap-2">
                        <i class="bi bi-cloud-arrow-up"></i>
                        <span>Simpan &amp; Unggah Foto</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const dropZone = document.getElementById('dropZone');
    const imageInput = document.getElementById('imageInput');
    const previewContainer = document.getElementById('previewContainer');
    const imagePreview = document.getElementById('imagePreview');
    const placeholderContent = document.getElementById('placeholderContent');

    function showPreview(file) {
        if (!file || !file.type.startsWith('image/')) return;
        const reader = new FileReader();
        reader.onload = function (e) {
            imagePreview.src = e.target.result;
            previewContainer.classList.remove('d-none');
            placeholderContent.classList.add('d-none');
        };
        reader.readAsDataURL(file);
    }

    imageInput.addEventListener('change', function () {
        if (this.files && this.files[0]) {
            showPreview(this.files[0]);
        }
    });

    ['dragenter', 'dragover'].forEach(eventName => {
        dropZone.addEventListener(eventName, function (e) {
            e.preventDefault();
            dropZone.classList.add('border-success');
        });
    });

    ['dragleave', 'drop'].forEach(eventName => {
        dropZone.addEventListener(eventName, function (e) {
            e.preventDefault();
            dropZone.classList.remove('border-success');
        });
    });

    dropZone.addEventListener('drop', function (e) {
        const files = e.dataTransfer.files;
        if (files && files.length > 0) {
            imageInput.files = files;
            showPreview(files[0]);
        }
    });
</script>
@endpush