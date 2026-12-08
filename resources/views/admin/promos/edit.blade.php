@extends('layouts.admin')

@section('title', 'Edit Tiket & Promo — The Forest Island CMS')
@section('breadcrumb', 'Edit Tiket & Promo')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold text-dark mb-1">Edit Paket Tiket &amp; Promo</h4>
        <p class="text-muted small mb-0">Perbarui informasi paket <strong>{{ $promo->title }}</strong>.</p>
    </div>
    <a href="{{ route('admin.promo.index') }}" class="btn btn-outline-secondary rounded-3">
        <i class="bi bi-arrow-left me-1"></i> Kembali
    </a>
</div>

<div class="card border-0 shadow-sm rounded-4">
    <div class="card-body p-4">
        <form action="{{ route('admin.promo.update', $promo) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="row g-3">
                <div class="col-md-8">
                    <label class="form-label fw-semibold">Nama Paket / Promo <span class="text-danger">*</span></label>
                    <input type="text" name="title" value="{{ old('title', $promo->title) }}"
                           class="form-control @error('title') is-invalid @enderror">
                    @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-4">
                    <label class="form-label fw-semibold">Kategori <span class="text-danger">*</span></label>
                    <select name="category" class="form-select @error('category') is-invalid @enderror">
                        @foreach (['Tiket Reguler', 'Promo Spesial', 'Paket Keluarga', 'Paket Rombongan'] as $cat)
                            <option value="{{ $cat }}" {{ old('category', $promo->category) === $cat ? 'selected' : '' }}>{{ $cat }}</option>
                        @endforeach
                    </select>
                    @error('category') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-12">
                    <label class="form-label fw-semibold">Subjudul / Tagline Singkat</label>
                    <input type="text" name="subtitle" value="{{ old('subtitle', $promo->subtitle) }}"
                           class="form-control @error('subtitle') is-invalid @enderror">
                    @error('subtitle') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-4">
                    <label class="form-label fw-semibold">Label Harga <span class="text-danger">*</span></label>
                    <input type="text" name="price_label" value="{{ old('price_label', $promo->price_label) }}"
                           class="form-control @error('price_label') is-invalid @enderror">
                    @error('price_label') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-4">
                    <label class="form-label fw-semibold">Satuan Harga <span class="text-danger">*</span></label>
                    <input type="text" name="unit_label" value="{{ old('unit_label', $promo->unit_label) }}"
                           class="form-control @error('unit_label') is-invalid @enderror">
                    @error('unit_label') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-4">
                    <label class="form-label fw-semibold">Berlaku Hingga (Opsional)</label>
                    <input type="date" name="valid_until"
                           value="{{ old('valid_until', $promo->valid_until?->format('Y-m-d')) }}"
                           class="form-control @error('valid_until') is-invalid @enderror">
                    @error('valid_until') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-12">
                    <label class="form-label fw-semibold">Daftar Fasilitas / Benefit (1 poin per baris)</label>
                    <textarea name="facilities" rows="4"
                              class="form-control @error('facilities') is-invalid @enderror">{{ old('facilities', $promo->facilities) }}</textarea>
                    @error('facilities') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-8">
                    <label class="form-label fw-semibold">Ganti Gambar Banner (Opsional, maks 2 MB)</label>
                    <input type="file" name="banner" accept="image/*"
                           class="form-control @error('banner') is-invalid @enderror">
                    @error('banner') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    <div class="mt-2 d-flex align-items-center gap-2">
                        <img src="{{ $promo->banner_url }}" alt="{{ $promo->title }}"
                             class="rounded-3 border" style="width: 84px; height: 56px; object-fit: cover;">
                        <small class="text-muted">Banner saat ini</small>
                    </div>
                </div>

                <div class="col-md-4 d-flex align-items-end">
                    <div class="form-check form-switch mb-2">
                        <input class="form-check-input" type="checkbox" role="switch" id="is_active"
                               name="is_active" value="1" {{ old('is_active', $promo->is_active) ? 'checked' : '' }}>
                        <label class="form-check-label fw-semibold" for="is_active">Tampilkan di Halaman User</label>
                    </div>
                </div>
            </div>

            <div class="mt-4 pt-3 border-top d-flex justify-content-end gap-2">
                <a href="{{ route('admin.promo.index') }}" class="btn btn-light px-4">Batal</a>
                <button type="submit" class="btn btn-forest px-4">
                    <i class="bi bi-check-lg me-1"></i> Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
