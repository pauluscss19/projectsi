@extends('layouts.app')

@section('title', 'Perbarui Data Pegawai - SIMPEG PRO')

@section('content')
<div class="mb-4">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb small mb-1">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}" class="text-decoration-none">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="{{ route('pegawai.index') }}" class="text-decoration-none">Direktori Pegawai</a></li>
            <li class="breadcrumb-item active">Perbarui Data</li>
        </ol>
    </nav>
    <h3 class="fw-bold mb-1">Perbarui Informasi Pegawai</h3>
    <p class="text-muted small mb-0">Lakukan perubahan pada data biodata atau unggah pembaruan pas foto resmi pegawai.</p>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card-modern p-4 p-md-5">
            <form action="{{ route('pegawai.update', $pegawai->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="mb-4">
                    <label class="form-label fw-semibold small">Nama Lengkap Pegawai <span class="text-danger">*</span></label>
                    <input type="text" name="nama_pegawai" value="{{ old('nama_pegawai', $pegawai->nama_pegawai) }}"
                           class="form-control py-2 @error('nama_pegawai') is-invalid @enderror">
                    @error('nama_pegawai')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold small">Jenis Kelamin <span class="text-danger">*</span></label>
                        <select name="jenis_kelamin" class="form-select py-2 @error('jenis_kelamin') is-invalid @enderror">
                            <option value="Laki-laki" {{ old('jenis_kelamin', $pegawai->jenis_kelamin) == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                            <option value="Perempuan" {{ old('jenis_kelamin', $pegawai->jenis_kelamin) == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                        </select>
                        @error('jenis_kelamin')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold small">Tanggal Lahir <span class="text-danger">*</span></label>
                        <input type="date" name="tanggal_lahir" value="{{ old('tanggal_lahir', $pegawai->tanggal_lahir) }}"
                               class="form-control py-2 @error('tanggal_lahir') is-invalid @enderror">
                        @error('tanggal_lahir')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold small">Kualifikasi Pendidikan Terakhir <span class="text-danger">*</span></label>
                    <select name="pendidikan_terakhir" class="form-select py-2 @error('pendidikan_terakhir') is-invalid @enderror">
                        @foreach(['SD', 'SMP', 'SMA/SMK', 'D3', 'S1', 'S2', 'S3'] as $pendidikan)
                            <option value="{{ $pendidikan }}" {{ old('pendidikan_terakhir', $pegawai->pendidikan_terakhir) == $pendidikan ? 'selected' : '' }}>
                                {{ $pendidikan }}
                            </option>
                        @endforeach
                    </select>
                    @error('pendidikan_terakhir')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold small">Pembaruan Pas Foto (Opsional)</label>
                    <input type="file" name="foto" accept=".jpg,.jpeg,.png"
                           class="form-control py-2 @error('foto') is-invalid @enderror">
                    <div class="form-text small">
                        Biarkan kosong jika tidak ingin mengganti foto. Format: <strong>JPG, JPEG, PNG</strong> (maksimal <strong>2 MB</strong>).
                    </div>
                    @error('foto')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-flex gap-2 pt-3 border-top">
                    <button type="submit" class="btn btn-primary px-4 py-2 fw-semibold rounded-3">
                        <i class="fa-solid fa-check me-1"></i> Simpan Perubahan
                    </button>
                    <a href="{{ route('pegawai.index') }}" class="btn btn-light border px-4 py-2 fw-semibold rounded-3">
                        Kembali
                    </a>
                </div>
            </form>
        </div>
    </div>

    <div class="col-lg-4 mt-4 mt-lg-0">
        <div class="card-modern p-4 text-center">
            <h6 class="fw-bold mb-3 text-start">Foto Profil Saat Ini</h6>
            @if($pegawai->foto)
                <img src="{{ asset('storage/' . $pegawai->foto) }}" alt="Foto {{ $pegawai->nama_pegawai }}"
                     class="img-fluid rounded-4 border shadow-sm mb-2" style="max-height: 220px; object-fit: cover;">
                <div class="small text-muted">Arsip foto tersimpan di server</div>
            @else
                <div class="py-5 bg-light rounded-4 border border-dashed text-muted">
                    <i class="fa-regular fa-image fs-1 mb-2 d-block"></i>
                    <span class="small">Belum ada foto profil yang diunggah</span>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection