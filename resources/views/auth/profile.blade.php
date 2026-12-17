@extends('layouts.app')

@section('title', 'Profil Akun Saya - SIMPEG PRO')

@section('content')
<div class="mb-4">
    <h3 class="fw-bold mb-1">Profil Akun Pengguna</h3>
    <p class="text-muted small mb-0">Informasi kredensial akun dan pengaturan keamanan kata sandi pribadi Anda.</p>
</div>

@if(session('success'))
    <div class="alert alert-success border-0 rounded-3 small mb-4">
        <i class="fa-solid fa-circle-check me-1"></i> {{ session('success') }}
    </div>
@endif

<div class="row g-4">
    {{-- Kartu Informasi Akun --}}
    <div class="col-lg-5">
        <div class="card-modern p-4 h-100">
            <div class="d-flex align-items-center gap-3 mb-4 pb-3 border-bottom">
                <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center fw-bold fs-4"
                     style="width: 60px; height: 60px;">
                    {{ strtoupper(substr($user->name, 0, 1)) }}
                </div>
                <div>
                    <h5 class="fw-bold mb-1">{{ $user->name }}</h5>
                    <span class="badge bg-primary bg-opacity-10 text-primary border border-primary border-opacity-25 rounded-pill">
                        <i class="fa-solid fa-shield-halved me-1"></i>
                        {{ $user->role === 'admin' ? 'Administrator SDM' : 'Staf / Pengguna' }}
                    </span>
                </div>
            </div>

            <div class="mb-3">
                <div class="small text-muted">Alamat Email Terdaftar</div>
                <div class="fw-semibold">{{ $user->email }}</div>
            </div>
            <div class="mb-3">
                <div class="small text-muted">Hak Akses Sistem</div>
                <div class="fw-semibold">
                    {{ $user->role === 'admin' ? 'Akses Penuh (Kelola Data & Direktori)' : 'Akses Baca (Dashboard, Direktori & Profil)' }}
                </div>
            </div>
            <div class="mb-3">
                <div class="small text-muted">Terdaftar Sejak</div>
                <div class="fw-semibold">{{ $user->created_at ? $user->created_at->translatedFormat('d F Y, H:i') . ' WIB' : '-' }}</div>
            </div>
            <div>
                <div class="small text-muted">Status Keamanan Sesi</div>
                <div class="text-success fw-semibold small">
                    <i class="fa-solid fa-circle-check me-1"></i> Sesi Terenkripsi & Aktif
                </div>
            </div>
        </div>
    </div>

    {{-- Kartu Ganti Kata Sandi --}}
    <div class="col-lg-7">
        <div class="card-modern p-4 h-100">
            <h5 class="fw-bold mb-1">Perbarui Kata Sandi</h5>
            <p class="text-muted small mb-4">Gunakan minimal 8 karakter dengan kombinasi huruf besar, huruf kecil, angka, dan simbol.</p>

            <form action="{{ route('profile.password') }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label for="current_password" class="form-label fw-semibold small">Kata Sandi Saat Ini</label>
                    <input type="password" id="current_password" name="current_password"
                           class="form-control @error('current_password') is-invalid @enderror"
                           placeholder="Masukkan kata sandi Anda saat ini" required>
                    @error('current_password')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label fw-semibold small">Kata Sandi Baru</label>
                    <input type="password" id="password" name="password"
                           class="form-control @error('password') is-invalid @enderror"
                           placeholder="Minimal 8 karakter kombinasi" required>
                    @error('password')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4">
                    <label for="password_confirmation" class="form-label fw-semibold small">Konfirmasi Kata Sandi Baru</label>
                    <input type="password" id="password_confirmation" name="password_confirmation"
                           class="form-control"
                           placeholder="Ulangi kata sandi baru Anda" required>
                </div>

                <button type="submit" class="btn btn-primary px-4 rounded-3 fw-semibold">
                    <i class="fa-solid fa-key me-1"></i> Simpan Kata Sandi Baru
                </button>
            </form>
        </div>
    </div>
</div>
@endsection