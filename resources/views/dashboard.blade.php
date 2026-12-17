@extends('layouts.app')

@section('title', 'Dashboard Kepegawaian - SIMPEG PRO')

@section('content')
<!-- HEADER HALAMAN -->
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <h3 class="fw-bold mb-1">Ringkasan Eksekutif SDM</h3>
        <p class="text-muted small mb-0">
            Pantau statistik demografi, komposisi gender, dan kualifikasi pendidikan seluruh pegawai secara real-time.
        </p>
    </div>

    <div class="d-flex gap-2">
        <a href="{{ route('pegawai.index') }}" class="btn btn-outline-primary rounded-3 fw-semibold">
            <i class="fa-solid fa-address-book me-1"></i> Lihat Direktori
        </a>
        @if(auth()->user()->role === 'admin')
            <a href="{{ route('pegawai.create') }}" class="btn btn-primary rounded-3 fw-semibold shadow-sm">
                <i class="fa-solid fa-plus me-1"></i> Tambah Pegawai
            </a>
        @endif
    </div>
</div>

<!-- KARTU STATISTIK KPI -->
<div class="row g-4 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="card-modern p-4 h-100">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="text-muted small fw-semibold mb-1">Total Pegawai Aktif</div>
                    <h2 class="fw-bold mb-0">{{ $total }}</h2>
                    <small class="text-success fw-medium"><i class="fa-solid fa-circle-check me-1"></i>Terdata di sistem</small>
                </div>
                <div class="rounded-3 bg-primary bg-opacity-10 text-primary p-3">
                    <i class="fa-solid fa-users fs-4"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="card-modern p-4 h-100">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="text-muted small fw-semibold mb-1">Pegawai Laki-laki</div>
                    <h2 class="fw-bold mb-0">{{ $laki }}</h2>
                    <small class="text-muted">{{ $total > 0 ? round(($laki / $total) * 100, 1) : 0 }}% dari total SDM</small>
                </div>
                <div class="rounded-3 bg-info bg-opacity-10 text-info p-3">
                    <i class="fa-solid fa-mars fs-4"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="card-modern p-4 h-100">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="text-muted small fw-semibold mb-1">Pegawai Perempuan</div>
                    <h2 class="fw-bold mb-0">{{ $perempuan }}</h2>
                    <small class="text-muted">{{ $total > 0 ? round(($perempuan / $total) * 100, 1) : 0 }}% dari total SDM</small>
                </div>
                <div class="rounded-3 bg-danger bg-opacity-10 text-danger p-3">
                    <i class="fa-solid fa-venus fs-4"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="card-modern p-4 h-100">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="text-muted small fw-semibold mb-1">Lulusan Sarjana (S1-S3)</div>
                    @php $sarjana = ($pendidikan[4] ?? 0) + ($pendidikan[5] ?? 0) + ($pendidikan[6] ?? 0); @endphp
                    <h2 class="fw-bold mb-0">{{ $sarjana }}</h2>
                    <small class="text-muted">Kualifikasi pendidikan tinggi</small>
                </div>
                <div class="rounded-3 bg-success bg-opacity-10 text-success p-3">
                    <i class="fa-solid fa-graduation-cap fs-4"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- GRAFIK VISUAL -->
<div class="row g-4">
    <div class="col-lg-7">
        <div class="card-modern p-4 h-100">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <h5 class="fw-bold mb-0">Komposisi Jenjang Pendidikan</h5>
                    <small class="text-muted">Distribusi pegawai berdasarkan tingkat pendidikan terakhir</small>
                </div>
                <span class="badge bg-light text-dark border">Data Terkini</span>
            </div>
            <div style="height: 290px;">
                <canvas id="chartPendidikan"></canvas>
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card-modern p-4 h-100">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <h5 class="fw-bold mb-0">Kelompok Rentang Usia</h5>
                    <small class="text-muted">Sebaran demografi usia produktif pegawai</small>
                </div>
                <span class="badge bg-light text-dark border">Tahun</span>
            </div>
            <div style="height: 290px;">
                <canvas id="chartUsia"></canvas>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Grafik Pendidikan
    new Chart(document.getElementById('chartPendidikan'), {
        type: 'bar',
        data: {
            labels: ['SD', 'SMP', 'SMA/SMK', 'D3', 'S1', 'S2', 'S3'],
            datasets: [{
                label: 'Jumlah Pegawai',
                data: @json($pendidikan),
                backgroundColor: '#2563eb',
                borderRadius: 8,
                maxBarThickness: 38
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: {
                y: { beginAtZero: true, ticks: { precision: 0 } },
                x: { grid: { display: false } }
            }
        }
    });

    // Grafik Usia
    new Chart(document.getElementById('chartUsia'), {
        type: 'doughnut',
        data: {
            labels: ['< 25 Thn', '25 - 35 Thn', '36 - 45 Thn', '46 - 55 Thn', '> 55 Thn'],
            datasets: [{
                data: [
                    {{ $usia['<25'] ?? 0 }},
                    {{ $usia['25-35'] ?? 0 }},
                    {{ $usia['36-45'] ?? 0 }},
                    {{ $usia['46-55'] ?? 0 }},
                    {{ $usia['>55'] ?? 0 }}
                ],
                backgroundColor: ['#38bdf8', '#2563eb', '#6366f1', '#f59e0b', '#64748b'],
                borderWidth: 2,
                borderColor: '#ffffff'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { position: 'bottom', labels: { boxWidth: 12, padding: 15 } }
            }
        }
    });
</script>
@endpush