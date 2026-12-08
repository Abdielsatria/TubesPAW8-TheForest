@extends('layouts.admin')

@section('title', 'Edit Data Admin — The Forest Island CMS')
@section('breadcrumb', 'Manajemen Admin › Edit Admin')

@section('content')
<div class="mx-auto" style="max-width: 720px;">
    <a href="{{ route('admin.users.index') }}" class="text-decoration-none text-secondary small d-inline-flex align-items-center gap-1 mb-3">
        <i class="bi bi-arrow-left"></i> Kembali ke Daftar Admin
    </a>

    <h2 class="fw-bold text-dark mb-1">Edit Data Admin</h2>
    <p class="text-secondary small mb-4">Perbarui informasi profil, peran, atau kata sandi akun administrator.</p>

    <div class="card border-0 shadow-sm rounded-4 p-4">
        <form action="{{ route('admin.users.update', $user) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label fw-semibold small">Nama Lengkap <span class="text-danger">*</span></label>
                <input type="text" name="name" value="{{ old('name', $user->name) }}"
                       class="form-control @error('name') is-invalid @enderror" required>
                @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold small">Email <span class="text-danger">*</span></label>
                <input type="email" name="email" value="{{ old('email', $user->email) }}"
                       class="form-control @error('email') is-invalid @enderror" required>
                @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-4">
                <label class="form-label fw-semibold small">Peran / Role <span class="text-danger">*</span></label>
                <select name="role" class="form-select @error('role') is-invalid @enderror" required>
                    <option value="Admin Konten" {{ old('role', $user->role) === 'Admin Konten' ? 'selected' : '' }}>Admin Konten</option>
                    <option value="Super Admin" {{ old('role', $user->role) === 'Super Admin' ? 'selected' : '' }}>Super Admin</option>
                </select>
                @error('role') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <hr class="my-4">
            <h6 class="fw-bold text-dark mb-1">Ubah Kata Sandi (Opsional)</h6>
            <p class="text-secondary small mb-3">Kosongkan jika tidak ingin mengubah kata sandi.</p>

            <div class="row g-3 mb-4">
                <div class="col-md-6">
                    <label class="form-label fw-semibold small">Kata Sandi Baru</label>
                    <input type="password" name="password"
                           class="form-control @error('password') is-invalid @enderror"
                           placeholder="Masukkan kata sandi baru">
                    @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold small">Konfirmasi Kata Sandi Baru</label>
                    <input type="password" name="password_confirmation"
                           class="form-control"
                           placeholder="Ulangi kata sandi baru">
                </div>
            </div>

            <div class="d-flex justify-content-end gap-2 pt-3 border-top">
                <a href="{{ route('admin.users.index') }}" class="btn btn-light border px-4">Batal</a>
                <button type="submit" class="btn btn-forest px-4 fw-semibold">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>
@endsection