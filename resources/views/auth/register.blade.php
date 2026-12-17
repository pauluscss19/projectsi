@extends('layouts.app')

@section('title', 'Pendaftaran Akun - SIMPEG')

@push('styles')
<style>
    .auth-wrapper {
        min-height: 100vh;
        display: flex;
        background-color: #ffffff;
    }

    .auth-hero {
        flex: 1.1;
        background: linear-gradient(145deg, #0f172a 0%, #1e3a8a 55%, #2563eb 100%);
        color: #ffffff;
        padding: 3.5rem;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        position: relative;
        overflow: hidden;
    }

    .auth-hero::before {
        content: '';
        position: absolute;
        width: 420px;
        height: 420px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(96, 165, 250, 0.22) 0%, transparent 70%);
        top: -100px;
        right: -100px;
    }

    .auth-form-side {
        flex: 0.9;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 2.5rem;
        background-color: #f8fafc;
    }

    .auth-card {
        width: 100%;
        max-width: 460px;
        background: #ffffff;
        padding: 2.5rem;
        border-radius: 20px;
        border: 1px solid #e2e8f0;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.05);
    }

    .policy-box {
        background: rgba(255, 255, 255, 0.08);
        border: 1px solid rgba(255, 255, 255, 0.14);
        border-radius: 14px;
        padding: 1.25rem 1.4rem;
        backdrop-filter: blur(8px);
        max-width: 520px;
    }

    @media (max-width: 991.98px) {
        .auth-hero {
            display: none;
        }
        .auth-form-side {
            flex: 1;
        }
    }
</style>
@endpush

@section('content')
<div class="auth-wrapper">
    <!-- Panel Kiri (Branding & Kebijakan Sandi) -->
    <div class="auth-hero">
        <div class="d-flex align-items-center gap-3 position-relative">
            <div class="brand-icon" style="width: 46px; height: 46px; font-size: 1.3rem;">
                <i class="fa-solid fa-building-user"></i>
            </div>
            <div>
                <div class="fw-bold fs-5 lh-1">SIMPEG</div>
                <small class="text-white-50">Sistem Informasi Manajemen Pegawai</small>
            </div>
        </div>

        <div class="my-auto position-relative">
            <span class="badge bg-primary bg-opacity-25 text-info border border-info border-opacity-25 rounded-pill px-3 py-2 mb-3">
                <i class="fa-solid fa-user-plus me-1"></i> Pendaftaran Akun Mandiri
            </span>
            <h1 class="fw-bold display-6 mb-3" style="line-height: 1.2;">
                Akses Direktori &amp; Statistik Kepegawaian
            </h1>
            <p class="text-white-50 mb-4" style="max-width: 520px; font-size: 0.98rem;">
                Daftarkan akun baru untuk melihat direktori pegawai dan ringkasan statistik SDM. Demi keamanan informasi perusahaan, setiap akun wajib menggunakan kata sandi berstandar tinggi.
            </p>

            <div class="policy-box">
                <div class="fw-semibold text-info small mb-2">
                    <i class="fa-solid fa-shield-halved me-1"></i> Kebijakan Keamanan Kata Sandi:
                </div>
                <ul class="text-white-50 small mb-0 ps-3">
                    <li class="mb-1">Minimal terdiri dari 8 karakter</li>
                    <li class="mb-1">Kombinasi huruf kapital (A–Z) dan huruf kecil (a–z)</li>
                    <li>Mengandung minimal satu angka (0–9) dan satu simbol (@, #, $, dll.)</li>
                </ul>
            </div>
        </div>

        <div></div>
    </div>

    <!-- Panel Kanan (Form Register) -->
    <div class="auth-form-side">
        <div class="auth-card">
            <div class="mb-4">
                <h3 class="fw-bold text-dark mb-1">Buat Akun Pengguna</h3>
                <p class="text-muted small mb-0">Lengkapi formulir di bawah ini untuk mendaftarkan akun baru Anda.</p>
            </div>

            <form action="{{ route('register.submit') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label fw-semibold small">Nama Lengkap</label>
                    <input type="text" name="name" value="{{ old('name') }}"
                           class="form-control py-2 @error('name') is-invalid @enderror"
                           placeholder="Contoh: Budi Santoso" required autofocus>
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold small">Alamat Email</label>
                    <input type="email" name="email" value="{{ old('email') }}"
                           class="form-control py-2 @error('email') is-invalid @enderror"
                           placeholder="nama@domain.ac.id" required>
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold small">Kata Sandi</label>
                    <div class="input-group">
                        <input type="password" id="regPassword" name="password"
                               class="form-control py-2 border-end-0 @error('password') is-invalid @enderror"
                               placeholder="Minimal 8 karakter kombinasi" required>
                        <button class="btn btn-light border border-start-0 text-muted" type="button" id="toggleRegPass">
                            <i class="fa-regular fa-eye"></i>
                        </button>
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="form-text" style="font-size: 0.75rem;">
                        Wajib memuat huruf besar, huruf kecil, angka, dan simbol.
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold small">Konfirmasi Kata Sandi</label>
                    <input type="password" name="password_confirmation"
                           class="form-control py-2"
                           placeholder="Ulangi kata sandi Anda" required>
                </div>

                <button type="submit" class="btn btn-primary w-100 py-2 rounded-3 fw-semibold mb-3">
                    <i class="fa-solid fa-user-plus me-1"></i> Daftarkan Akun
                </button>

                <div class="text-center small text-muted">
                    Sudah terdaftar di sistem?
                    <a href="{{ route('login') }}" class="text-primary fw-semibold text-decoration-none">Masuk di sini</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.getElementById('toggleRegPass')?.addEventListener('click', function () {
        const input = document.getElementById('regPassword');
        const icon = this.querySelector('i');
        if (input.type === 'password') {
            input.type = 'text';
            icon.classList.replace('fa-eye', 'fa-eye-slash');
        } else {
            input.type = 'password';
            icon.classList.replace('fa-eye-slash', 'fa-eye');
        }
    });
</script>
@endpush