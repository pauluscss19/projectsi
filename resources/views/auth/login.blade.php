@extends('layouts.app')

@section('title', 'Masuk Sistem - SIMPEG')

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
        max-width: 450px;
        background: #ffffff;
        padding: 2.5rem;
        border-radius: 20px;
        border: 1px solid #e2e8f0;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.05);
    }

    .feature-box {
        background: rgba(255, 255, 255, 0.08);
        border: 1px solid rgba(255, 255, 255, 0.14);
        border-radius: 14px;
        padding: 1.1rem 1.25rem;
        backdrop-filter: blur(8px);
    }

    .role-selector {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 0.65rem;
        background: #f1f5f9;
        padding: 0.4rem;
        border-radius: 12px;
    }

    .role-option input[type="radio"] {
        display: none;
    }

    .role-option label {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
        padding: 0.65rem 0.75rem;
        border-radius: 9px;
        font-size: 0.85rem;
        font-weight: 600;
        color: #475569;
        cursor: pointer;
        transition: all 0.2s ease;
        margin: 0;
        text-align: center;
    }

    .role-option input[type="radio"]:checked + label {
        background: #ffffff;
        color: #1d4ed8;
        box-shadow: 0 2px 8px rgba(15, 23, 42, 0.08);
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
    <!-- Panel Kiri -->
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
                <i class="fa-solid fa-lock me-1"></i> Portal Internal Terproteksi
            </span>
            <h1 class="fw-bold display-6 mb-3" style="line-height: 1.2;">
                Kelola Data Sumber Daya Manusia Secara Terpusat &amp; Akurat
            </h1>
            <p class="text-white-50 mb-4" style="max-width: 520px; font-size: 0.98rem;">
                Sistem Informasi Manajemen Pegawai memudahkan pengelolaan direktori karyawan, pemantauan demografi pendidikan, distribusi usia, serta penyimpanan arsip identitas pegawai secara aman.
            </p>

            <div class="row g-3" style="max-width: 540px;">
                <div class="col-sm-6">
                    <div class="feature-box h-100">
                        <i class="fa-solid fa-chart-line text-info fs-5 mb-2"></i>
                        <div class="fw-semibold small">Analitik Real-Time</div>
                        <div class="text-white-50" style="font-size: 0.78rem;">Statistik demografi &amp; pendidikan otomatis</div>
                    </div>
                </div>
                <div class="col-sm-6">
                    <div class="feature-box h-100">
                        <i class="fa-solid fa-user-shield text-info fs-5 mb-2"></i>
                        <div class="fw-semibold small">Kontrol Akses Peran</div>
                        <div class="text-white-50" style="font-size: 0.78rem;">Pemisahan hak akses Administrator &amp; Staf</div>
                    </div>
                </div>
            </div>
        </div>

        <div></div>
    </div>

    <!-- Panel Kanan -->
    <div class="auth-form-side">
        <div class="auth-card">
            <div class="mb-3">
                <h3 class="fw-bold text-dark mb-1">Masuk ke SIMPEG</h3>
                <p class="text-muted small mb-0">Pilih jenis akses akun Anda terlebih dahulu sebelum masuk.</p>
            </div>

            @if($errors->any())
                <div class="alert alert-danger border-0 rounded-3 small d-flex align-items-center gap-2 mb-3">
                    <i class="fa-solid fa-circle-exclamation fs-5"></i>
                    <div>{{ $errors->first() }}</div>
                </div>
            @endif

            <form action="{{ route('login.submit') }}" method="POST">
                @csrf

                <!-- 2 Pilihan Login: Staf/User vs Administrator -->
                <div class="mb-3">
                    <label class="form-label fw-semibold small">Pilih Jenis Akses</label>
                    <div class="role-selector">
                        <div class="role-option">
                            <input type="radio" name="login_as" id="roleUser" value="user"
                                   {{ old('login_as', 'user') === 'user' ? 'checked' : '' }}>
                            <label for="roleUser">
                                <i class="fa-solid fa-user"></i> Staf / User
                            </label>
                        </div>
                        <div class="role-option">
                            <input type="radio" name="login_as" id="roleAdmin" value="admin"
                                   {{ old('login_as') === 'admin' ? 'checked' : '' }}>
                            <label for="roleAdmin">
                                <i class="fa-solid fa-user-shield"></i> Administrator
                            </label>
                        </div>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold small">Alamat Email</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light border-end-0 text-muted">
                            <i class="fa-regular fa-envelope"></i>
                        </span>
                        <input type="email" name="email" value="{{ old('email') }}"
                               class="form-control border-start-0 ps-0 py-2"
                               placeholder="nama@domain.ac.id" required autofocus>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold small">Kata Sandi</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light border-end-0 text-muted">
                            <i class="fa-solid fa-key"></i>
                        </span>
                        <input type="password" id="loginPassword" name="password"
                               class="form-control border-start-0 border-end-0 ps-0 py-2"
                               placeholder="Masukkan kata sandi Anda" required>
                        <button class="btn btn-light border border-start-0 text-muted" type="button" id="toggleLoginPass">
                            <i class="fa-regular fa-eye"></i>
                        </button>
                    </div>
                </div>

                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="remember" id="remember">
                        <label class="form-check-label small text-muted" for="remember">
                            Ingat sesi saya
                        </label>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary w-100 py-2 rounded-3 fw-semibold mb-3" id="btnSubmitLogin">
                    <i class="fa-solid fa-right-to-bracket me-1"></i> Masuk sebagai Staf / User
                </button>

                <div class="text-center small text-muted">
                    Belum memiliki akun?
                    <a href="{{ route('register') }}" class="text-primary fw-semibold text-decoration-none">Daftar Akun Baru</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.getElementById('toggleLoginPass')?.addEventListener('click', function () {
        const input = document.getElementById('loginPassword');
        const icon = this.querySelector('i');
        if (input.type === 'password') {
            input.type = 'text';
            icon.classList.replace('fa-eye', 'fa-eye-slash');
        } else {
            input.type = 'password';
            icon.classList.replace('fa-eye-slash', 'fa-eye');
        }
    });

    const roleUser = document.getElementById('roleUser');
    const roleAdmin = document.getElementById('roleAdmin');
    const btnSubmit = document.getElementById('btnSubmitLogin');

    function updateLoginLabel() {
        if (roleAdmin && roleAdmin.checked) {
            btnSubmit.innerHTML = '<i class="fa-solid fa-shield-halved me-1"></i> Masuk sebagai Administrator';
        } else {
            btnSubmit.innerHTML = '<i class="fa-solid fa-right-to-bracket me-1"></i> Masuk sebagai Staf / User';
        }
    }

    roleUser?.addEventListener('change', updateLoginLabel);
    roleAdmin?.addEventListener('change', updateLoginLabel);
    updateLoginLabel();
</script>
@endpush