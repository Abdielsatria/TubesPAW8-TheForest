@extends('layouts.admin')

@section('title', 'Manajemen Admin — The Forest Island CMS')
@section('breadcrumb', 'Operasional › Manajemen Admin')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <h2 class="fw-bold text-dark mb-1">Manajemen Admin</h2>
        <p class="text-secondary small mb-0">Kelola akun administrator internal dan registrasi admin baru The Forest Island Purwokerto.</p>
    </div>
    <a href="{{ route('admin.users.create') }}" class="btn btn-forest rounded-3 px-4 py-2 fw-semibold small">
        <i class="bi bi-plus-lg me-1"></i> Registrasi Admin Baru
    </a>
</div>

{{-- Notifikasi Sukses / Error --}}
@if (session('success'))
    <div class="alert alert-success alert-dismissible fade show rounded-3 small" role="alert">
        <i class="bi bi-check-circle me-1"></i> {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@if (session('error'))
    <div class="alert alert-danger alert-dismissible fade show rounded-3 small" role="alert">
        <i class="bi bi-exclamation-triangle me-1"></i> {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="card border-0 shadow-sm rounded-4 overflow-hidden">
    {{-- Header Kartu: Search & Total --}}
    <div class="card-header bg-white border-bottom p-3 d-flex flex-wrap justify-content-between align-items-center gap-3">
        <form action="{{ route('admin.users.index') }}" method="GET" class="d-flex gap-2" style="max-width: 340px; width: 100%;">
            <div class="input-group input-group-sm">
                <span class="input-group-text bg-light border-end-0 text-secondary">
                    <i class="bi bi-search"></i>
                </span>
                <input type="text" name="search" value="{{ $search }}" class="form-control bg-light border-start-0" placeholder="Cari nama atau email admin...">
            </div>
            @if ($search)
                <a href="{{ route('admin.users.index') }}" class="btn btn-sm btn-outline-secondary">Reset</a>
            @endif
        </form>

        <div class="small text-secondary">
            Total Akun: <span class="badge bg-light text-dark border ms-1">{{ $users->total() }}</span>
        </div>
    </div>

    {{-- Tabel Data Admin --}}
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light text-secondary" style="font-size: 0.75rem;">
                <tr>
                    <th class="ps-4 py-3">ADMIN</th>
                    <th class="py-3">EMAIL / USERNAME</th>
                    <th class="py-3">PERAN</th>
                    <th class="py-3">TANGGAL DIBUAT</th>
                    <th class="pe-4 py-3 text-end">AKSI</th>
                </tr>
            </thead>
            <tbody class="small">
                @forelse ($users as $user)
                    <tr>
                        <td class="ps-4 py-3">
                            <div class="d-flex align-items-center gap-3">
                                <div class="rounded-circle d-flex align-items-center justify-content-center fw-bold text-forest bg-success bg-opacity-10"
                                     style="width: 38px; height: 38px; font-size: 0.85rem;">
                                    {{ strtoupper(substr($user->name, 0, 2)) }}
                                </div>
                                <div>
                                    <div class="fw-semibold text-dark">{{ $user->name }}</div>
                                    @if ($user->id === auth()->id())
                                        <span class="badge bg-secondary bg-opacity-10 text-secondary" style="font-size: 0.65rem;">Akun Anda</span>
                                    @endif
                                </div>
                            </div>
                        </td>
                        <td class="text-secondary">{{ $user->email }}</td>
                        <td>
                            @if ($user->role === 'Super Admin')
                                <span class="badge rounded-pill bg-success bg-opacity-10 text-success px-3 py-2 fw-semibold">Super Admin</span>
                            @else
                                <span class="badge rounded-pill bg-secondary bg-opacity-10 text-secondary px-3 py-2 fw-semibold">Admin Konten</span>
                            @endif
                        </td>
                        <td class="text-secondary">{{ $user->created_at->format('d M Y') }}</td>
                        <td class="pe-4 text-end">
                            <div class="d-inline-flex gap-1">
                                <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-sm btn-light border text-secondary" title="Edit Admin">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                @if ($user->id !== auth()->id())
                                    <form action="{{ route('admin.users.destroy', $user) }}" method="POST"
                                          onsubmit="return confirm('Yakin ingin menghapus akun admin {{ $user->name }}?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-light border text-danger" title="Hapus Admin">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center py-5 text-secondary">
                            Belum ada data admin yang cocok.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Footer Pagination --}}
    @if ($users->hasPages())
        <div class="card-footer bg-white border-top px-4 py-3 d-flex justify-content-between align-items-center">
            <small class="text-secondary">
                Menampilkan {{ $users->firstItem() }}–{{ $users->lastItem() }} dari {{$users->total() }} admin
            </small>
            <div>
                {{ $users->links() }}
            </div>
        </div>
    @endif
</div>
@endsection