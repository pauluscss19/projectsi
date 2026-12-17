<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>@yield('title', 'SIMPEG - Sistem Informasi Manajemen Pegawai')</title>

    <!-- Google Fonts: Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Bootstrap 5 CSS & Font Awesome 6 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <!-- DataTables Bootstrap 5 CSS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css">

    <style>
        :root {
            --sidebar-width: 265px;
            --primary-color: #2563eb;
            --primary-dark: #1d4ed8;
            --sidebar-bg: #0f172a;
            --sidebar-hover: #1e293b;
            --bg-body: #f8fafc;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--bg-body);
            color: #1e293b;
            overflow-x: hidden;
        }

        .sidebar {
            width: var(--sidebar-width);
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            background: var(--sidebar-bg);
            color: #f8fafc;
            display: flex;
            flex-direction: column;
            z-index: 1040;
            transition: transform 0.3s ease;
        }

        .sidebar-brand {
            padding: 1.5rem 1.5rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
            display: flex;
            align-items: center;
            gap: 0.85rem;
        }

        .brand-icon {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            background: linear-gradient(135deg, #3b82f6, #1d4ed8);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.15rem;
            color: #fff;
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.35);
            flex-shrink: 0;
        }

        .sidebar-menu {
            padding: 1.25rem 1rem;
            flex-grow: 1;
            overflow-y: auto;
        }

        .menu-label {
            font-size: 0.7rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: #64748b;
            padding: 0 0.75rem;
            margin-bottom: 0.5rem;
            margin-top: 1rem;
        }

        .menu-label:first-child {
            margin-top: 0;
        }

        .nav-link-custom {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.7rem 0.9rem;
            color: #cbd5e1;
            text-decoration: none;
            border-radius: 10px;
            font-weight: 500;
            font-size: 0.9rem;
            margin-bottom: 0.25rem;
            transition: all 0.2s ease;
        }

        .nav-link-custom:hover {
            background-color: var(--sidebar-hover);
            color: #ffffff;
        }

        .nav-link-custom.active {
            background: linear-gradient(135deg, #2563eb, #1d4ed8);
            color: #ffffff;
            font-weight: 600;
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.25);
        }

        .sidebar-footer {
            padding: 1rem 1.25rem;
            border-top: 1px solid rgba(255, 255, 255, 0.08);
            background: rgba(15, 23, 42, 0.6);
        }

        .main-wrapper {
            margin-left: var(--sidebar-width);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            transition: margin-left 0.3s ease;
        }

        .topbar {
            height: 70px;
            background: #ffffff;
            border-bottom: 1px solid #e2e8f0;
            padding: 0 1.75rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 1030;
        }

        .content-area {
            padding: 1.75rem;
            flex-grow: 1;
        }

        .card-modern {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04);
        }

        @media (max-width: 991.98px) {
            .sidebar {
                transform: translateX(-100%);
            }
            .sidebar.show {
                transform: translateX(0);
            }
            .main-wrapper {
                margin-left: 0;
            }
        }
    </style>
    @stack('styles')
</head>
<body>

@auth
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-brand">
            <div class="brand-icon">
                <i class="fa-solid fa-building-user"></i>
            </div>
            <div>
                <div class="fw-bold fs-6 text-white lh-1">SIMPEG</div>
                <small class="text-secondary d-block mt-1" style="font-size: 0.68rem; line-height: 1.2;">Sistem Informasi Manajemen Pegawai</small>
            </div>
        </div>

        <div class="sidebar-menu">
            <div class="menu-label">Menu Utama</div>
            <a href="{{ route('dashboard') }}" class="nav-link-custom {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i class="fa-solid fa-chart-pie fa-fw"></i>
                <span>Ringkasan &amp; Statistik</span>
            </a>
            <a href="{{ route('pegawai.index') }}" class="nav-link-custom {{ request()->routeIs('pegawai.*') && !request()->routeIs('pegawai.create') ? 'active' : '' }}">
                <i class="fa-solid fa-users fa-fw"></i>
                <span>Direktori Pegawai</span>
            </a>

            @if(Auth::user()->role === 'admin')
                <div class="menu-label">Administrasi SDM</div>
                <a href="{{ route('pegawai.create') }}" class="nav-link-custom {{ request()->routeIs('pegawai.create') ? 'active' : '' }}">
                    <i class="fa-solid fa-user-plus fa-fw"></i>
                    <span>Tambah Pegawai Baru</span>
                </a>
                <a href="{{ route('users.index') }}" class="nav-link-custom {{ request()->routeIs('users.*') ? 'active' : '' }}">
                    <i class="fa-solid fa-user-gear fa-fw"></i>
                    <span>Manajemen Pengguna</span>
                </a>
            @endif

            <div class="menu-label">Pengaturan Akun</div>
            <a href="{{ route('profile') }}" class="nav-link-custom {{ request()->routeIs('profile') ? 'active' : '' }}">
                <i class="fa-solid fa-id-card-clip fa-fw"></i>
                <span>Profil Akun Saya</span>
            </a>
        </div>

        <div class="sidebar-footer">
            <div class="d-flex align-items-center justify-content-between mb-2">
                <span class="small text-secondary">Hak Akses:</span>
                @if(Auth::user()->role === 'admin')
                    <span class="badge bg-primary rounded-pill px-2 py-1" style="font-size: 0.7rem;">
                        <i class="fa-solid fa-shield-halved me-1"></i>Administrator
                    </span>
                @else
                    <span class="badge bg-secondary rounded-pill px-2 py-1" style="font-size: 0.7rem;">
                        <i class="fa-solid fa-user me-1"></i>Staf / Pengguna
                    </span>
                @endif
            </div>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-outline-danger btn-sm w-100 rounded-3 fw-semibold">
                    <i class="fa-solid fa-right-from-bracket me-1"></i> Keluar Sistem
                </button>
            </form>
        </div>
    </aside>

    <div class="main-wrapper">
        <header class="topbar">
            <div class="d-flex align-items-center gap-3">
                <button class="btn btn-light border d-lg-none" id="sidebarToggle" type="button">
                    <i class="fa-solid fa-bars"></i>
                </button>
                <div class="d-none d-sm-block">
                    <span class="text-muted small">Portal Kepegawaian Terpadu</span>
                </div>
            </div>

            <a href="{{ route('profile') }}" class="d-flex align-items-center gap-3 text-decoration-none text-dark">
                <div class="text-end d-none d-md-block">
                    <div class="fw-bold small text-dark">{{ Auth::user()->name }}</div>
                    <div class="text-muted" style="font-size: 0.75rem;">{{ Auth::user()->email }}</div>
                </div>
                <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center fw-bold"
                     style="width: 40px; height: 40px; font-size: 0.95rem;">
                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                </div>
            </a>
        </header>

        <main class="content-area">
            @yield('content')
        </main>

        <footer class="px-4 py-3 border-top bg-white text-muted small d-flex flex-wrap justify-content-between align-items-center">
            <span><strong>SIMPEG</strong> &bull; Sistem Informasi Manajemen Pegawai</span>
            <span>Keamanan Informasi &amp; Manajemen Akses Terproteksi</span>
        </footer>
    </div>
@else
    @yield('content')
@endauth

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        document.getElementById('sidebarToggle')?.addEventListener('click', function () {
            document.getElementById('sidebar').classList.toggle('show');
        });
    </script>

    @if(session('success'))
        <script>
            Swal.fire({
                icon: 'success',
                title: 'Berhasil',
                text: @json(session('success')),
                timer: 2600,
                showConfirmButton: false
            });
        </script>
    @endif

    @stack('scripts')
</body>
</html>