@extends('layouts.app')

@section('title', 'Profil Pegawai - SIMPEG PRO')

@section('content')
<div class="mb-4">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb small mb-1">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}" class="text-decoration-none">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="{{ route('pegawai.index') }}" class="text-decoration-none">Direktori Pegawai</a></li>
            <li class="breadcrumb-item active">Detail Profil</li>
        </ol>
    </nav>
    <h3 class="fw-bold mb-1">Kartu Identitas & Profil Pegawai</h3>
    <p class="text-muted small mb-0">Rincian informasi kepegawaian yang tercatat secara resmi dalam database perusahaan.</p>
</div>

<div class="card-modern overflow-hidden">
    <!-- Banner Profil -->
    <div style="height: 120px; background: linear-gradient(135deg, #0f172a 0%, #2563eb 100%);"></div>

    <div class="p-4 p-md-5 pt-0">
        <div class="d-flex flex-wrap justify-content-between align-items-end gap-3" style="margin-top: -55px;">
            <div class="d-flex align-items-end gap-3">
                @if($pegawai->foto)
                    <img src="{{ asset('storage/' . $pegawai->foto) }}" alt="Foto {{ $pegawai->nama_pegawai }}"
                         class="rounded-4 border border-4 border-white shadow bg-white"
                         style="width: 115px; height: 115px; object-fit: cover;">
                @else
                    <div class="rounded-4 border border-4 border-white shadow bg-primary text-white fw-bold d-flex align-items-center justify-content-center fs-1"
                         style="width: 115px; height: 115px;">
                        {{ strtoupper(substr($pegawai->nama_pegawai, 0, 1)) }}
                    </div>
                @endif

                <div class="pb-1">
                    <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25 rounded-pill mb-1">
                        <i class="fa-solid fa-circle-check me-1"></i> Pegawai Aktif
                    </span>
                    <h4 class="fw-bold mb-0">{{ $pegawai->nama_pegawai }}</h4>
                    <span class="text-muted small">Nomor Registrasi: #EMP-{{ str_pad($pegawai->id, 4, '0', STR_PAD_LEFT) }}</span>
                </div>
            </div>

            <div class="d-flex gap-2">
                <a href="{{ route('pegawai.index') }}" class="btn btn-light border fw-semibold rounded-3">
                    <i class="fa-solid fa-arrow-left me-1"></i> Kembali ke Direktori
                </a>
                @if(auth()->user()->role === 'admin')
                    <a href="{{ route('pegawai.edit', $pegawai->id) }}" class="btn btn-warning fw-semibold rounded-3">
                        <i class="fa-solid fa-pen-to-square me-1"></i> Perbarui Profil
                    </a>
                @endif
            </div>
        </div>

        <hr class="my-4">

        <div class="row g-4">
            <div class="col-md-6 col-lg-3">
                <div class="p-3 rounded-3 bg-light">
                    <div class="small text-muted mb-1"><i class="fa-solid fa-venus-mars me-1"></i> Jenis Kelamin</div>
                    <div class="fw-bold text-dark">{{ $pegawai->jenis_kelamin }}</div>
                </div>
            </div>

            <div class="col-md-6 col-lg-3">
                <div class="p-3 rounded-3 bg-light">
                    <div class="small text-muted mb-1"><i class="fa-solid fa-graduation-cap me-1"></i> Pendidikan Terakhir</div>
                    <div class="fw-bold text-dark">{{ $pegawai->pendidikan_terakhir }}</div>
                </div>
            </div>

            <div class="col-md-6 col-lg-3">
                <div class="p-3 rounded-3 bg-light">
                    <div class="small text-muted mb-1"><i class="fa-solid fa-calendar-day me-1"></i> Tanggal Lahir</div>
                    <div class="fw-bold text-dark">{{ \Carbon\Carbon::parse($pegawai->tanggal_lahir)->translatedFormat('d F Y') }}</div>
                </div>
            </div>

            <div class="col-md-6 col-lg-3">
                <div class="p-3 rounded-3 bg-light">
                    <div class="small text-muted mb-1"><i class="fa-solid fa-hourglass-half me-1"></i> Usia Saat Ini</div>
                    <div class="fw-bold text-dark">{{ \Carbon\Carbon::parse($pegawai->tanggal_lahir)->age }} Tahun</div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection