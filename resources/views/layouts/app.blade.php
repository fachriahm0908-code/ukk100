<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Pengaduan Sarana Sekolah')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --biru-gelap: #0a2342;
            --biru-medium: #1a4a8a;
            --biru-terang: #2979d0;
            --biru-muda: #4fa3e0;
            --biru-pale: #deeeff;
            --biru-accent: #00aaff;
            --putih: #ffffff;
            --abu-terang: #f4f8ff;
            --abu: #e8f0fe;
            --teks-gelap: #0d1b2a;
            --teks-medium: #3a5168;
        }

        * { font-family: 'Plus Jakarta Sans', sans-serif; }

        body {
            background-color: #f0f5ff;
            color: var(--teks-gelap);
            min-height: 100vh;
        }

        /* NAVBAR */
        .navbar-custom {
            background: linear-gradient(135deg, var(--biru-gelap) 0%, var(--biru-medium) 100%);
            box-shadow: 0 2px 20px rgba(10,35,66,0.3);
            padding: 12px 0;
        }

        .navbar-brand-text {
            font-size: 1.15rem;
            font-weight: 800;
            color: white !important;
            letter-spacing: -0.3px;
        }

        .navbar-brand-text span {
            color: var(--biru-accent);
        }

        .school-icon {
            background: rgba(255,255,255,0.15);
            border-radius: 10px;
            padding: 6px 10px;
            margin-right: 10px;
            font-size: 1.2rem;
        }

        .nav-link-custom {
            color: rgba(255,255,255,0.85) !important;
            font-weight: 500;
            font-size: 0.875rem;
            padding: 6px 14px !important;
            border-radius: 8px;
            transition: all 0.2s;
        }

        .nav-link-custom:hover {
            background: rgba(255,255,255,0.1);
            color: white !important;
        }

        .nav-link-custom.active {
            background: rgba(255,255,255,0.15);
            color: white !important;
        }

        .btn-logout {
            background: rgba(255,255,255,0.1);
            border: 1px solid rgba(255,255,255,0.2);
            color: white;
            font-size: 0.8rem;
            font-weight: 600;
            padding: 6px 14px;
            border-radius: 8px;
            transition: all 0.2s;
        }

        .btn-logout:hover {
            background: rgba(255,100,100,0.3);
            border-color: rgba(255,100,100,0.4);
            color: white;
        }

        .badge-role {
            font-size: 0.7rem;
            font-weight: 600;
            padding: 3px 10px;
            border-radius: 20px;
        }

        .badge-admin { background: linear-gradient(135deg, #ff6b35, #ff9500); }
        .badge-siswa { background: linear-gradient(135deg, var(--biru-terang), var(--biru-accent)); }

        /* SIDEBAR (admin) */
        .sidebar {
            background: linear-gradient(180deg, var(--biru-gelap) 0%, #0d2d52 100%);
            min-height: calc(100vh - 62px);
            width: 240px;
            position: fixed;
            left: 0;
            top: 62px;
            padding: 20px 0;
            z-index: 100;
            box-shadow: 4px 0 20px rgba(0,0,0,0.15);
        }

        .sidebar-menu {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .sidebar-menu-label {
            font-size: 0.65rem;
            font-weight: 700;
            letter-spacing: 1.5px;
            color: rgba(255,255,255,0.35);
            text-transform: uppercase;
            padding: 16px 20px 6px;
        }

        .sidebar-menu li a {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 20px;
            color: rgba(255,255,255,0.7);
            text-decoration: none;
            font-size: 0.875rem;
            font-weight: 500;
            border-radius: 0;
            transition: all 0.2s;
            border-left: 3px solid transparent;
        }

        .sidebar-menu li a:hover,
        .sidebar-menu li a.active {
            color: white;
            background: rgba(255,255,255,0.08);
            border-left-color: var(--biru-accent);
        }

        .sidebar-menu li a i {
            font-size: 1rem;
            width: 20px;
        }
        .main-content {
            flex: 1;
            min-width: 0;
            width: 100%;
        }


        .content-with-sidebar {
            margin-left: 240px;
            padding: 24px;
        }

        /* CARDS */
        .card-modern {
            background: white;
            border: none;
            border-radius: 14px;
            box-shadow: 0 2px 16px rgba(26,74,138,0.08);
            transition: box-shadow 0.2s;
        }

        .card-modern:hover {
            box-shadow: 0 4px 24px rgba(26,74,138,0.14);
        }

        .card-stat {
            border-radius: 14px;
            padding: 20px;
            color: white;
            position: relative;
            overflow: hidden;
        }

        .card-stat::after {
            content: '';
            position: absolute;
            top: -30px;
            right: -30px;
            width: 120px;
            height: 120px;
            border-radius: 50%;
            background: rgba(255,255,255,0.08);
        }

        .card-stat-1 { background: linear-gradient(135deg, #1a4a8a, #2979d0); }
        .card-stat-2 { background: linear-gradient(135deg, #ff8c42, #ff6b35); }
        .card-stat-3 { background: linear-gradient(135deg, #2dba6a, #17a854); }
        .card-stat-4 { background: linear-gradient(135deg, #9b59b6, #8e44ad); }

        .stat-number {
            font-size: 2.2rem;
            font-weight: 800;
            line-height: 1;
        }

        .stat-label {
            font-size: 0.8rem;
            opacity: 0.85;
            font-weight: 500;
        }

        .stat-icon {
            font-size: 2rem;
            opacity: 0.25;
            position: absolute;
            right: 20px;
            bottom: 15px;
        }

        /* PAGE HEADER */
        .page-header {
            background: linear-gradient(135deg, var(--biru-gelap) 0%, var(--biru-medium) 100%);
            border-radius: 14px;
            padding: 24px 28px;
            color: white;
            margin-bottom: 24px;
        }

        .page-header h4 {
            font-weight: 800;
            margin: 0;
            font-size: 1.3rem;
        }

        .page-header p {
            margin: 4px 0 0;
            opacity: 0.75;
            font-size: 0.85rem;
        }

        /* FORMS */
        .form-label { font-weight: 600; font-size: 0.85rem; color: var(--teks-medium); }

        .form-control, .form-select {
            border: 1.5px solid #d5e3f5;
            border-radius: 9px;
            padding: 10px 14px;
            font-size: 0.9rem;
            transition: all 0.2s;
        }

        .form-control:focus, .form-select:focus {
            border-color: var(--biru-terang);
            box-shadow: 0 0 0 3px rgba(41,121,208,0.1);
        }

        /* BUTTONS */
        .btn-primary-custom {
            background: linear-gradient(135deg, var(--biru-terang), var(--biru-medium));
            border: none;
            border-radius: 9px;
            font-weight: 600;
            font-size: 0.9rem;
            padding: 10px 24px;
            transition: all 0.2s;
        }

        .btn-primary-custom:hover {
            background: linear-gradient(135deg, var(--biru-medium), var(--biru-gelap));
            transform: translateY(-1px);
            box-shadow: 0 4px 16px rgba(41,121,208,0.3);
        }

        .btn-outline-custom {
            border: 1.5px solid var(--biru-terang);
            color: var(--biru-terang);
            background: transparent;
            border-radius: 9px;
            font-weight: 600;
            font-size: 0.875rem;
            padding: 8px 20px;
            transition: all 0.2s;
        }

        .btn-outline-custom:hover {
            background: var(--biru-terang);
            color: white;
        }

        /* TABLE */
        .table-modern {
            border-radius: 12px;
            overflow: hidden;
        }

        .table-modern thead th {
            background: linear-gradient(135deg, var(--biru-gelap), var(--biru-medium));
            color: white;
            font-weight: 600;
            font-size: 0.8rem;
            letter-spacing: 0.5px;
            text-transform: uppercase;
            border: none;
            padding: 12px 16px;
        }

        .table-modern tbody tr {
            border-bottom: 1px solid #edf3fd;
            transition: background 0.15s;
        }

        .table-modern tbody tr:hover { background: #f0f7ff; }
        .table-modern tbody td { padding: 12px 16px; font-size: 0.875rem; border: none; }

        /* BADGES STATUS */
        .badge-status {
            font-size: 0.75rem;
            font-weight: 600;
            padding: 5px 12px;
            border-radius: 20px;
        }

        .badge-menunggu { background: #fff3cd; color: #856404; }
        .badge-diproses { background: #cfe2ff; color: #084298; }
        .badge-selesai  { background: #d1e7dd; color: #0a3622; }
        .badge-ditolak  { background: #f8d7da; color: #58151c; }

        /* PRIORITY */
        .badge-tinggi  { background: #f8d7da; color: #842029; }
        .badge-sedang  { background: #fff3cd; color: #664d03; }
        .badge-rendah  { background: #d1e7dd; color: #0a3622; }

        /* AUTH PAGE */
        .auth-wrapper {
            min-height: 100vh;
            background: linear-gradient(135deg, var(--biru-gelap) 0%, var(--biru-medium) 60%, var(--biru-terang) 100%);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .auth-card {
            background: white;
            border-radius: 20px;
            padding: 40px;
            width: 100%;
            max-width: 420px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.2);
        }

        .auth-logo {
            background: linear-gradient(135deg, var(--biru-gelap), var(--biru-terang));
            border-radius: 16px;
            width: 60px;
            height: 60px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.6rem;
            color: white;
            margin: 0 auto 20px;
        }

        .alert-custom {
            border-radius: 10px;
            border: none;
            font-size: 0.875rem;
        }

        .main-content {
            max-width: 900px;
        }

        /* Breadcrumb */
        .breadcrumb-custom .breadcrumb-item {
            font-size: 0.8rem;
            color: var(--teks-medium);
        }

        .breadcrumb-custom .breadcrumb-item.active {
            color: var(--biru-terang);
            font-weight: 600;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .sidebar { transform: translateX(-100%); }
            .content-with-sidebar { margin-left: 0; }
        }
    </style>
    @yield('styles')
</head>
<body>

@auth
<nav class="navbar navbar-expand-lg navbar-custom sticky-top">
    <div class="container-fluid px-4">
        <a class="navbar-brand d-flex align-items-center" href="/">
            <img src="{{asset('img/logo.png')}}" alt="" width="40px; height:auto;">
            <span class="navbar-brand-text">Lapor.<span>in</span></span>
        </a>

        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMain">
            <i class="bi bi-list text-white fs-4"></i>
        </button>

        <div class="collapse navbar-collapse" id="navbarMain">
            <ul class="navbar-nav ms-auto align-items-center gap-1">
                @if(auth()->user()->role === 'siswa')
                @endif

                <li class="nav-item ms-2">
                    <span class="badge badge-role {{ auth()->user()->role === 'admin' ? 'badge-admin' : 'badge-siswa' }}">
                        {{ strtoupper(auth()->user()->role) }}
                    </span>
                </li>

                <li class="nav-item ms-1">
                    <span class="nav-link-custom" style="cursor:default;">
                        <i class="bi bi-person-circle me-1"></i>
                        {{ auth()->user()->name }}
                    </span>
                </li>

                <li class="nav-item ms-1">
                    <form action="{{ route('logout') }}" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="btn-logout">
                            <i class="bi bi-box-arrow-right me-1"></i> Keluar
                        </button>
                    </form>
                </li>
            </ul>
        </div>
    </div>
</nav>

@if(auth()->user()->role === 'admin')
    <div class="d-flex">
        <!-- SIDEBAR ADMIN -->
        <aside class="sidebar">
            <ul class="sidebar-menu">
                <li class="sidebar-menu-label">Menu Utama</li>
                <li>
                    <a href="{{ route('admin.dashboard') }}" class="{{ request()->is('admin/dashboard') ? 'active' : '' }}">
                        <i class="bi bi-speedometer2"></i> Dashboard
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.pengaduan.index') }}" class="{{ request()->is('admin/pengaduan*') ? 'active' : '' }}">
                        <i class="bi bi-inbox"></i> Semua Pengaduan
                    </a>
                    <a href="{{ route('admin.pengaduan.index', ['status' => 'menunggu']) }}" class="{{ request()->query('status') === 'menunggu' ? 'active' : '' }}">
                        <i class="bi bi-clock-history"></i> Menunggu
                        @php $menunggu = \App\Models\Pengaduan::where('status','menunggu')->count(); @endphp
                        @if($menunggu > 0)
                            <span class="badge bg-warning text-dark ms-auto" style="font-size:0.65rem;">{{ $menunggu }}</span>
                        @endif
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.pengaduan.index', ['status' => 'diproses']) }}">
                        <i class="bi bi-arrow-repeat"></i> Diproses
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.pengaduan.index', ['status' => 'selesai']) }}">
                        <i class="bi bi-check2-circle"></i> Selesai
                    </a>
                </li>
                <li class="sidebar-menu-label">Sistem</li>
                <li>
                    <a href="{{ route('admin.users.index') }}" class="{{ request()->is('admin/users*') ? 'active' : '' }}">
                        <i class="bi bi-people"></i> Data Pengguna
                    </a>
                </li>
            </ul>
        </aside>

        <main class="content-with-sidebar flex-grow-1">
            @yield('content')
        </main>
    </div>
@else
    <main class="container- py-4">
        @yield('content')
    </main>
@endif

@else
    @yield('content')
@endauth

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
@yield('scripts')
</body>
</html>
