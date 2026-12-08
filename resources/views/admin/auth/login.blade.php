@extends('layouts.app')

@section('title', 'Login Admin — The Forest Island Purwokerto')

@section('content')
<section class="py-5">
    <div class="container py-4">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-5 col-xl-4">
                <div class="card border-0 shadow rounded-4 p-4 p-sm-5 bg-white">
                    {{-- Badge --}}
                    <div class="mb-3">
                        <span class="badge rounded-pill bg-success bg-opacity-10 text-success px-3 py-2 fw-semibold" style="font-size: 0.7rem; letter-spacing: 0.5px;">
                            <i class="bi bi-circle-fill me-1" style="font-size: 0.45rem;"></i>
                            PORTAL INTERNAL ADMIN
                        </span>
                    </div>

                    <h2 class="fw-bold text-forest mb-1">Login</h2>
                    <p class="text-secondary small mb-4">
                        Masuk ke dasbor pengelolaan The Forest Island Purwokerto.
                    </p>

                    {{-- Pesan setelah Logout --}}
                    @if (session('status'))
                        <div class="alert alert-success py-2 small rounded-3">
                            {{ session('status') }}
                        </div>
                    @endif

                    {{-- Pesan Error Login --}}
                    @if ($errors->any())
                        <div class="alert alert-danger py-2 small rounded-3">
                            {{ $errors->first() }}
                        </div>
                    @endif

                    <form action="{{ route('login.post') }}" method="POST">
                        @csrf

                        {{-- Input Email --}}
                        <div class="mb-3">
                            <label for="email" class="form-label fw-semibold small text-dark">Email</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0 text-secondary">
                                    <i class="bi bi-person"></i>
                                </span>
                                <input
                                    type="email"
                                    id="email"
                                    name="email"
                                    value="{{ old('email') }}"
                                    class="form-control bg-light border-start-0 @error('email') is-invalid @enderror"
                                    placeholder="admin@forestisland.id"
                                    required
                                    autofocus
                                >
                            </div>
                        </div>

                        {{-- Input Kata Sandi --}}
                        <div class="mb-3">
                            <label for="password" class="form-label fw-semibold small text-dark">Kata Sandi</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0 text-secondary">
                                    <i class="bi bi-lock"></i>
                                </span>
                                <input
                                    type="password"
                                    id="password"
                                    name="password"
                                    class="form-control bg-light border-start-0 border-end-0 @error('password') is-invalid @enderror"
                                    placeholder="Masukkan kata sandi"
                                    required
                                >
                                <button type="button" class="input-group-text bg-light border-start-0 text-secondary" id="togglePassword">
                                    <i class="bi bi-eye" id="eyeIcon"></i>
                                </button>
                            </div>
                        </div>

                        {{-- Remember Me --}}
                        <div class="form-check mb-4">
                            <input class="form-check-input" type="checkbox" name="remember" id="remember">
                            <label class="form-check-label small text-secondary" for="remember">
                                Ingat saya di perangkat ini
                            </label>
                        </div>

                        <button type="submit" class="btn btn-forest w-100 py-2.5 rounded-pill fw-semibold">
                            Masuk ke Sistem
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
    document.getElementById('togglePassword').addEventListener('click', function () {
        const input = document.getElementById('password');
        const icon = document.getElementById('eyeIcon');
        if (input.type === 'password') {
            input.type = 'text';
            icon.classList.replace('bi-eye', 'bi-eye-slash');
        } else {
            input.type = 'password';
            icon.classList.replace('bi-eye-slash', 'bi-eye');
        }
    });
</script>
@endsection