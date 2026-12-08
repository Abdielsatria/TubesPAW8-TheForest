@extends('layouts.admin')

@section('title', 'Registrasi Admin Baru — The Forest Island CMS')
@section('breadcrumb', 'Manajemen Admin › Registrasi Admin Baru')

@section('content')
<div class="mx-auto" style="max-width: 720px;">
    <a href="{{ route('admin.users.index') }}" class="text-decoration-none text-secondary small d-inline-flex align-items-center gap-1 mb-3">
        <i class="bi bi-arrow-left"></i> Kembali ke Daftar Admin
    </a>

    <h2 class="fw-bold text-dark mb-1">Registrasi Admin Baru</h2>
    <p class="text-secondary small mb-4">Daftarkan akun admin internal baru untuk mengelola konten CMS The Forest Island.</p>

    <div class="card border-0 shadow-sm rounded-4 p-4">
        <form action="{{ route('admin.users.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label fw-semibold small">Nama Lengkap <span class="text-danger">*</span></label>
                <input type="text" name="name" value="{{ old('name') }}"
                       class="form-control @error('name') is-invalid @enderror"
                       placeholder="Masukkan nama lengkap admin" required>
                @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold small">Email <span class="text-danger">*</span></label>
                <input type="email" name="email" value="{{ old('email') }}"
                       class="form-control @error('email') is-invalid @enderror"
                       placeholder="contoh@forestisland.id" required>
                @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold small">Peran / Role <span class="text-danger">*</span></label>
                <select name="role" class="form-select @error('role') is-invalid @enderror" required>
                    <option value="Admin Konten" {{ old('role') === 'Admin Konten' ? 'selected' : '' }}>Admin Konten</option>
                    <option value="Super Admin" {{ old('role') === 'Super Admin' ? 'selected' : '' }}>Super Admin</option>
                </select>
                @error('role') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="row g-3 mb-3">
                <div class="col-md-6">
                    <label class="form-label fw-semibold small">Kata Sandi <span class="text-danger">*</span></label>
                    <input type="password" name="password"
                           class="form-control @error('password') is-invalid @enderror"
                           placeholder="Minimal 8 karakter" required>
                    @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold small">Konfirmasi Kata Sandi <span class="text-danger">*</span></label>
                    <input type="password" name="password_confirmation"
                           class="form-control"
                           placeholder="Ulangi kata sandi" required>
                </div>
            </div>

            {{-- Kotak Info Keamanan --}}
            <div class="alert alert-success bg-success bg-opacity-10 border-success border-opacity-25 text-forest small rounded-3 d-flex align-items-center gap-2 mb-4">
                <i class="bi bi-info-circle fs-5"></i>
                <span>Akun baru hanya dapat didaftarkan oleh admin yang sudah login demi keamanan portal internal.</span>
            </div>

            <div class="d-flex justify-content-end gap-2 pt-3 border-top">
                <a href="{{ route('admin.users.index') }}" class="btn btn-light border px-4">Batal</a>
                <button type="submit" class="btn btn-forest px-4 fw-semibold">Daftarkan Admin</button>
            </div>
        </form>
    </div>
</div>
@endsection