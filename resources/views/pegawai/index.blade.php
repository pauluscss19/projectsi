@extends('layouts.app')

@section('title', 'Direktori Pegawai - SIMPEG PRO')

@section('content')
<!-- HEADER HALAMAN -->
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <h3 class="fw-bold mb-1">Direktori Data Pegawai</h3>
        <p class="text-muted small mb-0">
            Kelola dan telusuri informasi profil, kualifikasi pendidikan, serta arsip identitas seluruh pegawai perusahaan.
        </p>
    </div>

    @if(auth()->user()->role === 'admin')
        <a href="{{ route('pegawai.create') }}" class="btn btn-primary rounded-3 fw-semibold shadow-sm">
            <i class="fa-solid fa-user-plus me-1"></i> Tambah Pegawai Baru
        </a>
    @endif
</div>

@if(session('success'))
<script>
    document.addEventListener('DOMContentLoaded', function() {
        Swal.fire({
            icon: 'success',
            title: 'Operasi Berhasil',
            text: '{{ session('success') }}',
            timer: 2200,
            showConfirmButton: false
        });
    });
</script>
@endif

<!-- TABEL DIREKTORI -->
<div class="card-modern p-4">
    <div class="table-responsive">
        <table id="tablePegawai" class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th width="50">No</th>
                    <th>Identitas Pegawai</th>
                    <th>Jenis Kelamin</th>
                    <th>Pendidikan Terakhir</th>
                    <th>Tanggal Lahir</th>
                    <th>Usia</th>
                    <th width="140" class="text-center">Tindakan</th>
                </tr>
            </thead>
            <tbody>
                @foreach($pegawai as $p)
                <tr>
                    <td class="text-muted fw-medium">{{ $loop->iteration }}</td>
                    <td>
                        <div class="d-flex align-items-center gap-3">
                            @if($p->foto)
                                <img src="{{ asset('storage/' . $p->foto) }}" alt="Foto {{ $p->nama_pegawai }}"
                                     class="rounded-circle border" style="width:44px;height:44px;object-fit:cover;">
                            @else
                                <div class="rounded-circle bg-primary bg-opacity-10 text-primary fw-bold d-flex align-items-center justify-content-center"
                                     style="width:44px;height:44px;">
                                    {{ strtoupper(substr($p->nama_pegawai, 0, 1)) }}
                                </div>
                            @endif
                            <div>
                                <div class="fw-bold text-dark">{{ $p->nama_pegawai }}</div>
                                <small class="text-muted">ID Pegawai: #EMP-{{ str_pad($p->id, 4, '0', STR_PAD_LEFT) }}</small>
                            </div>
                        </div>
                    </td>
                    <td>
                        @if($p->jenis_kelamin == 'Laki-laki')
                            <span class="badge bg-primary bg-opacity-10 text-primary border border-primary border-opacity-25 px-3 py-2 rounded-pill">
                                <i class="fa-solid fa-mars me-1"></i> Laki-laki
                            </span>
                        @else
                            <span class="badge bg-danger bg-opacity-10 text-danger border border-danger border-opacity-25 px-3 py-2 rounded-pill">
                                <i class="fa-solid fa-venus me-1"></i> Perempuan
                            </span>
                        @endif
                    </td>
                    <td>
                        <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25 px-3 py-2 rounded-pill">
                            <i class="fa-solid fa-graduation-cap me-1"></i> {{ $p->pendidikan_terakhir }}
                        </span>
                    </td>
                    <td class="text-muted">{{ \Carbon\Carbon::parse($p->tanggal_lahir)->translatedFormat('d M Y') }}</td>
                    <td>
                        <span class="fw-semibold text-dark">{{ \Carbon\Carbon::parse($p->tanggal_lahir)->age }}</span>
                        <span class="text-muted small">Tahun</span>
                    </td>
                    <td class="text-center">
                        <div class="d-flex justify-content-center gap-1">
                            <a href="{{ route('pegawai.show', $p->id) }}" class="btn btn-sm btn-light border text-primary" title="Lihat Detail Profil">
                                <i class="fa-solid fa-eye"></i>
                            </a>

                            @if(auth()->user()->role === 'admin')
                                <a href="{{ route('pegawai.edit', $p->id) }}" class="btn btn-sm btn-light border text-warning" title="Perbarui Data">
                                    <i class="fa-solid fa-pen-to-square"></i>
                                </a>

                                <form action="{{ route('pegawai.destroy', $p->id) }}" method="POST" class="delete-form d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-light border text-danger" title="Hapus Data">
                                        <i class="fa-solid fa-trash-can"></i>
                                    </button>
                                </form>
                            @endif
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function () {
    $('#tablePegawai').DataTable({
        responsive: true,
        language: {
            search: "Pencarian Cepat:",
            searchPlaceholder: "Ketik nama atau pendidikan...",
            lengthMenu: "Tampilkan _MENU_ data",
            info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ pegawai",
            infoEmpty: "Belum ada data pegawai tersimpan",
            zeroRecords: "Data pegawai tidak ditemukan",
            paginate: { previous: "Sebelumnya", next: "Berikutnya" }
        }
    });
});

$('.delete-form').submit(function(e){
    e.preventDefault();
    let form = this;
    Swal.fire({
        title: 'Konfirmasi Penghapusan Data',
        text: 'Data pegawai beserta arsip fotonya akan dihapus secara permanen dari sistem.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#dc2626',
        cancelButtonColor: '#64748b',
        confirmButtonText: 'Ya, Hapus Permanen',
        cancelButtonText: 'Batalkan'
    }).then((result) => {
        if (result.isConfirmed) {
            form.submit();
        }
    });
});
</script>
@endpush