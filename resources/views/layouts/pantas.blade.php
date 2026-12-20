<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') — Sistem PANTAS</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:opsz,wght@9..40,400;9..40,500;9..40,600&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        :root {
            --pantas-cream: #FFF8F0;
            --pantas-caramel: #C08552;
            --pantas-chestnut: #8C5A3C;
            --pantas-espresso: #4B2E2B;
            --pantas-espresso-dark: #3B2321;
            --pantas-border: #EADBC8;
            --sidebar-width: 245px;

            /* Alias agar kompatibel dengan class lama di modul keuangan */
            --coffee-dark: var(--pantas-espresso);
            --coffee-sidebar: var(--pantas-espresso);
            --caramel: var(--pantas-caramel);
            --cream-bg: var(--pantas-cream);
            --border-soft: var(--pantas-border);
            --text-muted: #7C6F66;
        }

        html { font-size: 13.5px; scroll-behavior: smooth; }
        body {
            background-color: var(--pantas-cream);
            color: var(--pantas-espresso);
            font-family: 'DM Sans', sans-serif;
            overflow-x: hidden;
        }
        h1, h2, h3, h4, h5, h6, .font-heading {
            font-family: 'Plus Jakarta Sans', sans-serif;
            color: var(--pantas-espresso);
        }

        /* SIDEBAR */
        .sidebar {
            width: var(--sidebar-width);
            min-height: 100vh;
            background-color: var(--pantas-espresso);
            color: #E8D9CA;
            position: fixed;
            top: 0;
            left: 0;
            z-index: 1000;
            transition: margin-left 0.25s ease;
            overflow-y: auto;
        }
        body.sidebar-collapsed .sidebar { margin-left: calc(-1 * var(--sidebar-width)); }
        body.sidebar-collapsed .main-wrapper { margin-left: 0; }

        .sidebar-profile {
            background-color: var(--pantas-espresso-dark);
            padding: 1.15rem 1rem;
            border-bottom: 1px solid rgba(255, 248, 240, 0.08);
        }
        .avatar-circle {
            width: 40px; height: 40px;
            background-color: var(--pantas-caramel);
            color: var(--pantas-cream);
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-weight: 700; font-size: 0.95rem;
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            flex-shrink: 0;
        }
        .sidebar-nav { padding: 0.5rem 0; list-style: none; margin: 0; }
        .sidebar-nav .nav-header {
            padding: 0.85rem 1.1rem 0.35rem;
            font-size: 0.68rem; text-transform: uppercase;
            letter-spacing: 0.08em; color: #B99E8B; font-weight: 700;
        }
        .sidebar-nav .nav-link-item {
            display: flex; align-items: center; justify-content: space-between;
            padding: 0.55rem 1.1rem;
            color: #DFCBB9; text-decoration: none;
            font-size: 0.84rem; font-weight: 500;
            border-left: 3.5px solid transparent;
            transition: all 0.2s;
        }
        .sidebar-nav .nav-link-item:hover {
            background-color: var(--pantas-espresso-dark);
            color: var(--pantas-cream);
        }
        .sidebar-nav .nav-link-item.active,
        .sidebar-nav .nav-link-item.active-sub {
            background-color: var(--pantas-espresso-dark);
            color: #FFFFFF;
            border-left-color: var(--pantas-caramel);
            font-weight: 600;
        }

        /* MAIN WRAPPER & TOPBAR */
        .main-wrapper {
            margin-left: var(--sidebar-width);
            min-height: 100vh;
            transition: margin-left 0.25s ease;
        }
        .topbar {
            background-color: #FFFFFF;
            border-bottom: 1px solid var(--pantas-border);
            padding: 0.65rem 1.35rem;
        }
        .btn-toggle-sidebar {
            background-color: var(--pantas-caramel); color: #FFFFFF;
            border: none; border-radius: 5px; padding: 0.32rem 0.62rem; line-height: 1;
        }
        .btn-toggle-sidebar:hover { background-color: var(--pantas-chestnut); color: #FFFFFF; }

        /* UNIFIED CARDS & TABLES (Kompatibel untuk widget-card maupun card-pantas) */
        .widget-card, .card-pantas {
            background-color: #FFFFFF;
            border: 1px solid var(--pantas-border);
            border-top: 3px solid var(--pantas-border);
            border-radius: 8px;
            box-shadow: 0 2px 6px rgba(75, 46, 43, 0.03);
        }
        .card-pantas { padding: 1.25rem; }
        .widget-card.accent-top, .card-pantas.accent-top { border-top-color: var(--pantas-caramel); }
        .widget-header {
            padding: 0.85rem 1.15rem;
            border-bottom: 1px solid #F3EAE0;
            display: flex; align-items: center; justify-content: space-between;
        }
        .widget-header h6 { font-size: 0.9rem; }
        .widget-body { padding: 1.15rem; }

        .table-pantas thead th {
            background-color: var(--pantas-chestnut);
            color: var(--pantas-cream);
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 0.78rem; font-weight: 600;
            border-color: var(--pantas-chestnut);
            padding: 0.65rem 0.75rem;
        }
        .table-pantas tbody td {
            border-color: var(--pantas-border);
            font-size: 0.83rem;
            vertical-align: middle;
            padding: 0.65rem 0.75rem;
        }
        .table-pantas tbody tr:hover { background-color: #FDF7EF; }

        .btn-pantas {
            background-color: var(--pantas-caramel);
            border-color: var(--pantas-caramel);
            color: #FFFFFF; font-weight: 600; font-size: 0.82rem;
        }
        .btn-pantas:hover {
            background-color: var(--pantas-chestnut);
            border-color: var(--pantas-chestnut);
            color: #FFFFFF;
        }

        .progress-pantas { height: 8px; background-color: #F3EAE0; border-radius: 999px; }
        .progress-pantas .progress-bar { background-color: var(--pantas-caramel); }

        .badge-aman { background-color: #E6F4EA; color: #1E6B38; border: 1px solid #B7DFC2; font-size: 0.72rem; }
        .badge-peringatan { background-color: #FEF0D9; color: #9A5500; border: 1px solid #F7D098; font-size: 0.72rem; }
        .badge-bahaya { background-color: #FCE8E6; color: #A51D24; border: 1px solid #F4B8B4; font-size: 0.72rem; }
        .badge-netral { background-color: #F3ECE4; color: var(--pantas-chestnut); border: 1px solid var(--pantas-border); font-size: 0.72rem; }

        @media (max-width: 992px) {
            .sidebar { margin-left: calc(-1 * var(--sidebar-width)); }
            .main-wrapper { margin-left: 0; }
            body.sidebar-mobile-open .sidebar { margin-left: 0; }
        }
    </style>
</head>
<body>

<aside class="sidebar" id="sidebar">
    <div class="sidebar-profile">
        <div class="d-flex align-items-center" style="gap: 0.75rem;">
            <div class="avatar-circle">PN</div>
            <div>
                <div class="fw-bold text-white font-heading" style="font-size: 0.88rem; line-height: 1.2;">Bendahara RW</div>
                <small style="color: #C7B19E; font-size: 0.74rem;">Sistem PANTAS</small>
            </div>
        </div>
    </div>

    <ul class="sidebar-nav pb-4">
        <!-- MODUL 1: KEUANGAN & AUDIT -->
        <li class="nav-header">Keuangan & Audit</li>
        <li>
            <a href="{{ route('pantas.keuangan') }}" class="nav-link-item {{ request()->routeIs('pantas.keuangan') ? 'active' : '' }}">
                <span><i class="bi bi-pie-chart-fill me-2"></i> Ringkasan Kas & Grafik</span>
            </a>
        </li>
        <li>
            <a href="{{ route('pantas.keuangan.kas_nota') }}" class="nav-link-item {{ request()->routeIs('pantas.keuangan.kas_nota') ? 'active' : '' }}">
                <span><i class="bi bi-receipt me-2"></i> Kas Proyek & Nota Mitra</span>
            </a>
        </li>
        <li>
            <a href="{{ route('pantas.keuangan.audit') }}" class="nav-link-item {{ request()->routeIs('pantas.keuangan.audit') ? 'active' : '' }}">
                <span><i class="bi bi-shield-check me-2"></i> Audit RAB & Pecah Nota</span>
            </a>
        </li>
        <li>
            <a href="{{ route('pantas.keuangan.efisiensi') }}" class="nav-link-item {{ request()->routeIs('pantas.keuangan.efisiensi') ? 'active' : '' }}">
                <span><i class="bi bi-bar-chart-steps me-2"></i> Efisiensi & Pemerataan</span>
            </a>
        </li>
        <li>
            <a href="{{ route('pantas.keuangan.transaksi') }}" class="nav-link-item {{ request()->routeIs('pantas.keuangan.transaksi') ? 'active' : '' }}">
                <span><i class="bi bi-plus-square me-2"></i> Input RAB & Nota</span>
            </a>
        </li>

        <!-- MODUL 2: PROYEK & BANSOS -->
        <li class="nav-header">Proyek & Bansos</li>
        <li>
            <a href="{{ route('pantas.proyek') }}" class="nav-link-item {{ request()->routeIs('pantas.proyek') ? 'active' : '' }}">
                <span><i class="bi bi-grid-1x2-fill me-2"></i> Ringkasan Patungan</span>
            </a>
        </li>
        <li>
            <a href="{{ route('pantas.proyek.patungan') }}" class="nav-link-item {{ request()->routeIs('pantas.proyek.patungan') ? 'active' : '' }}">
                <span><i class="bi bi-people-fill me-2"></i> Patungan & Donasi</span>
            </a>
        </li>
        <li>
            <a href="{{ route('pantas.proyek.material_tukang') }}" class="nav-link-item {{ request()->routeIs('pantas.proyek.material_tukang') ? 'active' : '' }}">
                <span><i class="bi bi-tools me-2"></i> Kekurangan RAB & Tukang</span>
            </a>
        </li>
        <li>
            <a href="{{ route('pantas.proyek.fisik_bansos') }}" class="nav-link-item {{ request()->routeIs('pantas.proyek.fisik_bansos') ? 'active' : '' }}">
                <span><i class="bi bi-house-check-fill me-2"></i> Milestone & Bansos</span>
            </a>
        </li>
        <li>
            <a href="{{ route('pantas.proyek.input') }}" class="nav-link-item {{ request()->routeIs('pantas.proyek.input') ? 'active' : '' }}">
                <span><i class="bi bi-plus-circle me-2"></i> Input Proyek & Donasi</span>
            </a>
        </li>

        <!-- MODUL 3: WARGA & SURVEI -->
        <li class="nav-header">Warga & Survei</li>
        <li>
            <a href="{{ route('pantas.warga') }}" class="nav-link-item {{ request()->routeIs('pantas.warga') ? 'active' : '' }}">
                <span><i class="bi bi-person-lines-fill me-2"></i> Katalog Kelayakan</span>
            </a>
        </li>
        <li>
            <a href="{{ route('pantas.warga.prioritas') }}" class="nav-link-item {{ request()->routeIs('pantas.warga.prioritas') ? 'active' : '' }}">
                <span><i class="bi bi-house-exclamation-fill me-2"></i> Prioritas & Bansos</span>
            </a>
        </li>
        <li>
            <a href="{{ route('pantas.warga.verifikasi') }}" class="nav-link-item {{ request()->routeIs('pantas.warga.verifikasi') ? 'active' : '' }}">
                <span><i class="bi bi-patch-check-fill me-2"></i> Verifikasi Donasi</span>
            </a>
        </li>
        <li>
            <a href="{{ route('pantas.warga.input') }}" class="nav-link-item {{ request()->routeIs('pantas.warga.input') ? 'active' : '' }}">
                <span><i class="bi bi-person-plus-fill me-2"></i> Input Warga & Survei</span>
            </a>
        </li>
    </ul>
</aside>

<div class="main-wrapper">
    <header class="topbar d-flex justify-content-between align-items-center">
        <div class="d-flex align-items-center gap-3">
            <button class="btn-toggle-sidebar" id="btnToggleSidebar" type="button" title="Buka / Tutup Sidebar">
                <i class="bi bi-list fs-5"></i>
            </button>
            <input type="text" id="quickSearch" class="form-control form-control-sm border-0 bg-transparent" placeholder="Filter baris tabel di halaman ini..." style="width: 260px; font-size: 0.82rem;">
        </div>

        <div class="d-flex align-items-center gap-3">
            <span class="text-muted d-none d-md-inline" style="font-size: 0.8rem;">
                Panel <strong>PANTAS</strong> — {!! View::hasSection('breadcrumb') ? View::getSection('breadcrumb') : (View::hasSection('page_title') ? View::getSection('page_title') : 'Dashboard') !!}
            </span>
            <span class="fw-semibold" style="color: var(--pantas-espresso); font-size: 0.8rem;">
                <i class="bi bi-geo-alt-fill me-1" style="color: var(--pantas-caramel);"></i>RW 01–04
            </span>
        </div>
    </header>

    @if(session('success') || session('sukses'))
        <div class="alert alert-success rounded-0 mb-0 border-0 border-bottom py-2 px-4" style="font-size: 0.84rem;">
            <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') ?? session('sukses') }}
        </div>
    @endif

    <div class="container-fluid p-4">
        @hasSection('page_title')
        <div class="mb-4">
            <h4 class="fw-bold mb-1">@yield('page_title')</h4>
            @hasSection('page_subtitle')
                <p class="mb-0 text-muted" style="font-size: 0.85rem;">@yield('page_subtitle')</p>
            @endif
        </div>
        @endif

        @yield('content')
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    document.getElementById('btnToggleSidebar').addEventListener('click', function () {
        if (window.innerWidth <= 992) {
            document.body.classList.toggle('sidebar-mobile-open');
        } else {
            document.body.classList.toggle('sidebar-collapsed');
        }
        setTimeout(() => window.dispatchEvent(new Event('resize')), 260);
    });

    const quickSearch = document.getElementById('quickSearch');
    if (quickSearch) {
        quickSearch.addEventListener('keyup', function () {
            const keyword = this.value.toLowerCase();
            document.querySelectorAll('.searchable-table tbody tr, .table-pantas tbody tr').forEach(row => {
                row.style.display = row.textContent.toLowerCase().includes(keyword) ? '' : 'none';
            });
        });
    }
</script>
@stack('scripts')
</body>
</html>