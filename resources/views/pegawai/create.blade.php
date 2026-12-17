@extends('layouts.app')

@section('title', 'Tambah Pegawai Baru - SIMPEG PRO')

@section('content')
<div class="mb-4">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb small mb-1">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}" class="text-decoration-none">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="{{ route('pegawai.index') }}" class="text-decoration-none">Direktori Pegawai</a></li>
            <li class="breadcrumb-item active">Tambah Pegawai</li>
        </ol>
    </nav>
    <h3 class="fw-bold mb-1">Registrasi Data Pegawai Baru</h3>
    <p class="text-muted small mb-0">Lengkapi seluruh informasi biodata dan kualifikasi pegawai sesuai dokumen resmi kepegawaian.</p>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card-modern p-4 p-md-5">
            <form action="{{ route('pegawai.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="mb-4">
                    <label class="form-label fw-semibold small">Nama Lengkap Pegawai <span class="text-danger">*</span></label>
                    <input type="text" name="nama_pegawai" value="{{ old('nama_pegawai') }}"
                           class="form-control py-2 @error('nama_pegawai') is-invalid @enderror"
                           placeholder="Masukkan nama lengkap beserta gelar (jika ada)">
                    <div class="form-text small">Nama pegawai harus unik dan minimal terdiri dari 3 karakter.</div>
                    @error('nama_pegawai')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold small">Jenis Kelamin <span class="text-danger">*</span></label>
                        <select name="jenis_kelamin" class="form-select py-2 @error('jenis_kelamin') is-invalid @enderror">
                            <option value="">-- Pilih Jenis Kelamin --</option>
                            <option value="Laki-laki" {{ old('jenis_kelamin') == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                            <option value="Perempuan" {{ old('jenis_kelamin') == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                        </select>
                        @error('jenis_kelamin')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold small">Tanggal Lahir <span class="text-danger">*</span></label>
                        <input type="date" name="tanggal_lahir" value="{{ old('tanggal_lahir') }}"
                               class="form-control py-2 @error('tanggal_lahir') is-invalid @enderror">
                        @error('tanggal_lahir')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold small">Kualifikasi Pendidikan Terakhir <span class="text-danger">*</span></label>
                    <select name="pendidikan_terakhir" class="form-select py-2 @error('pendidikan_terakhir') is-invalid @enderror">
                        <option value="">-- Pilih Jenjang Pendidikan --</option>
                        @foreach(['SD', 'SMP', 'SMA/SMK', 'D3', 'S1', 'S2', 'S3'] as $pendidikan)
                            <option value="{{ $pendidikan }}" {{ old('pendidikan_terakhir') == $pendidikan ? 'selected' : '' }}>
                                {{ $pendidikan }}
                            </option>
                        @endforeach
                    </select>
                    @error('pendidikan_terakhir')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold small">Pas Foto Resmi Pegawai (Opsional)</label>
                    <input type="file" name="foto" accept=".jpg,.jpeg,.png"
                           class="form-control py-2 @error('foto') is-invalid @enderror">
                    <div class="form-text small">
                        <i class="fa-solid fa-circle-info text-primary me-1"></i>
                        Format berkas yang diizinkan: <strong>JPG, JPEG, atau PNG</strong> dengan ukuran maksimal <strong>2 MB</strong>.
                    </div>
                    @error('foto')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-flex gap-2 pt-3 border-top">
                    <button type="submit" class="btn btn-primary px-4 py-2 fw-semibold rounded-3">
                        <i class="fa-solid fa-floppy-disk me-1"></i> Simpan Data Pegawai
                    </button>
                    <a href="{{ route('pegawai.index') }}" class="btn btn-light border px-4 py-2 fw-semibold rounded-3">
                        Batal
                    </a>
                </div>
            </form>
        </div>
    </div>

    <div class="col-lg-4 mt-4 mt-lg-0">
        <div class="card-modern p-4 bg-white">
            <h6 class="fw-bold mb-3"><i class="fa-solid fa-circle-question text-primary me-2"></i>Panduan Pengisian</h6>
            <ul class="small text-muted ps-3 mb-0">
                <li class="mb-2">Pastikan penulisan nama sesuai dengan Kartu Tanda Penduduk (KTP) atau SK Pengangkatan.</li>
                <li class="mb-2">Tanggal lahir digunakan sistem secara otomatis untuk menghitung usia aktif pegawai pada dashboard.</li>
                <li>Gunakan pas foto berlatar belakang rapi untuk mempermudah identifikasi di direktori perusahaan.</li>
            </ul>
        </div>
    </div>
</div>
@endsection