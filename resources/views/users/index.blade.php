@extends('layouts.app')

@section('title', 'Manajemen Akun Pengguna - SIMPEG')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <h3 class="fw-bold mb-1">Manajemen Akun &amp; Hak Akses</h3>
        <p class="text-muted small mb-0">Kelola peran pengguna (Administrator atau Staf) secara langsung tanpa membuka database.</p>
    </div>
</div>

@if(session('error'))
    <div class="alert alert-danger border-0 rounded-3 small mb-4">
        <i class="fa-solid fa-circle-exclamation me-1"></i> {{ session('error') }}
    </div>
@endif

<div class="card-modern p-4">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th class="ps-3">Pengguna</th>
                    <th>Email</th>
                    <th>Peran Saat Ini</th>
                    <th>Terdaftar</th>
                    <th class="text-end pe-3">Ubah Hak Akses</th>
                </tr>
            </thead>
            <tbody>
                @foreach($users as $u)
                    <tr>
                        <td class="ps-3">
                            <div class="d-flex align-items-center gap-2">
                                <div class="rounded-circle bg-primary bg-opacity-10 text-primary fw-bold d-flex align-items-center justify-content-center"
                                     style="width: 36px; height: 36px; font-size: 0.85rem;">
                                    {{ strtoupper(substr($u->name, 0, 1)) }}
                                </div>
                                <div>
                                    <div class="fw-semibold text-dark">
                                        {{ $u->name }}
                                        @if($u->id === Auth::id())
                                            <span class="badge bg-info bg-opacity-10 text-info border border-info border-opacity-25 ms-1" style="font-size: 0.68rem;">Akun Anda</span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </td>
                        <td class="text-muted small">{{ $u->email }}</td>
                        <td>
                            @if($u->role === 'admin')
                                <span class="badge bg-primary rounded-pill px-3 py-1">
                                    <i class="fa-solid fa-shield-halved me-1"></i> Administrator
                                </span>
                            @else
                                <span class="badge bg-secondary rounded-pill px-3 py-1">
                                    <i class="fa-solid fa-user me-1"></i> Staf / Pengguna
                                </span>
                            @endif
                        </td>
                        <td class="text-muted small">
                            {{ $u->created_at ? $u->created_at->format('d/m/Y') : '-' }}
                        </td>
                        <td class="text-end pe-3">
                            @if($u->id !== Auth::id())
                                <div class="d-inline-flex align-items-center gap-2">
                                    <form action="{{ route('users.role', $u->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('PATCH')
                                        @if($u->role === 'user')
                                            <input type="hidden" name="role" value="admin">
                                            <button type="submit" class="btn btn-sm btn-outline-primary rounded-3 fw-semibold">
                                                <i class="fa-solid fa-arrow-up-right-dots me-1"></i> Jadikan Admin
                                            </button>
                                        @else
                                            <input type="hidden" name="role" value="user">
                                            <button type="submit" class="btn btn-sm btn-outline-secondary rounded-3 fw-semibold">
                                                <i class="fa-solid fa-user me-1"></i> Jadikan Staf
                                            </button>
                                        @endif
                                    </form>

                                    <form action="{{ route('users.destroy', $u->id) }}" method="POST" class="d-inline"
                                          onsubmit="return confirm('Yakin ingin menghapus akun {{ $u->name }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger rounded-3" title="Hapus Akun">
                                            <i class="fa-solid fa-trash-can"></i>
                                        </button>
                                    </form>
                                </div>
                            @else
                                <span class="text-muted small fst-italic">Sedang aktif</span>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection