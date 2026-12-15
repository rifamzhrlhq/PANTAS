<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PANTAS — Dashboard Keuangan & Audit Bedah Rumah</title>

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
            --sidebar-width: 225px;
        }

        html {
            font-size: 13.5px;
            scroll-behavior: smooth;
        }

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
        }

        body.sidebar-collapsed .sidebar {
            margin-left: calc(-1 * var(--sidebar-width));
        }

        body.sidebar-collapsed .main-wrapper {
            margin-left: 0;
        }

        .sidebar-profile {
            background-color: var(--pantas-espresso-dark);
            padding: 1.15rem 1rem;
            border-bottom: 1px solid rgba(255, 248, 240, 0.08);
        }

        .avatar-circle {
            width: 40px;
            height: 40px;
            background-color: var(--pantas-caramel);
            color: var(--pantas-cream);
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-weight: 700;
            font-size: 0.95rem;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .sidebar-nav {
            padding: 0.5rem 0;
            list-style: none;
            margin: 0;
        }

        .sidebar-nav .nav-header {
            padding: 0.65rem 1.1rem 0.3rem;
            font-size: 0.68rem;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: #B99E8B;
            font-weight: 700;
        }

        .sidebar-nav .nav-link-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0.58rem 1.1rem;
            color: #DFCBB9;
            text-decoration: none;
            font-size: 0.85rem;
            font-weight: 500;
            border-left: 3.5px solid transparent;
            transition: all 0.2s;
            cursor: pointer;
            user-select: none;
        }

        .sidebar-nav .nav-link-item:hover {
            background-color: var(--pantas-espresso-dark);
            color: var(--pantas-cream);
        }

        .sidebar-nav .nav-link-item.active {
            background-color: var(--pantas-espresso-dark);
            color: #FFFFFF;
            border-left-color: var(--pantas-caramel);
            font-weight: 600;
        }

        .chevron-icon {
            transition: transform 0.25s ease;
            font-size: 0.75rem;
        }

        .nav-link-item.collapsed .chevron-icon {
            transform: rotate(-90deg);
        }

        .sidebar-submenu {
            background-color: #321D1B;
            padding: 0.25rem 0;
            list-style: none;
            overflow: hidden;
            max-height: 240px;
            transition: max-height 0.28s ease, padding 0.28s ease;
        }

        .sidebar-submenu.closed {
            max-height: 0;
            padding-top: 0;
            padding-bottom: 0;
        }

        .sidebar-submenu a {
            display: block;
            padding: 0.42rem 1rem 0.42rem 2.45rem;
            color: #C7B19E;
            text-decoration: none;
            font-size: 0.8rem;
            transition: color 0.15s;
        }

        .sidebar-submenu a:hover, .sidebar-submenu a.active-sub {
            color: #FFFFFF;
            font-weight: 600;
        }

        .main-wrapper {
            margin-left: var(--sidebar-width);
            min-height: 100vh;
            transition: margin-left 0.25s ease;
        }

        .topbar {
            background-color: #FFFFFF;
            border-bottom: 1px solid var(--pantas-border);
            padding: 0.55rem 1.25rem;
        }

        .btn-toggle-sidebar {
            background-color: var(--pantas-caramel);
            color: #FFFFFF;
            border: none;
            border-radius: 5px;
            padding: 0.3rem 0.6rem;
            line-height: 1;
            transition: background-color 0.2s;
        }

        .btn-toggle-sidebar:hover {
            background-color: var(--pantas-chestnut);
            color: #FFFFFF;
        }

        .notif-wrapper {
            position: relative;
            display: inline-block;
        }

        .notif-trigger {
            background: transparent;
            border: none;
            color: var(--pantas-chestnut);
            padding: 0.25rem 0.4rem;
            border-radius: 6px;
            transition: background-color 0.2s, color 0.2s;
        }

        .notif-trigger:hover {
            background-color: #FDF3E7;
            color: var(--pantas-espresso);
        }

        .notif-hover-preview {
            position: absolute;
            top: 125%;
            right: -10px;
            width: 300px;
            background-color: #FFFFFF;
            border: 1px solid var(--pantas-border);
            border-top: 3px solid var(--pantas-caramel);
            border-radius: 8px;
            box-shadow: 0 10px 25px rgba(75, 46, 43, 0.14);
            z-index: 1050;
            opacity: 0;
            visibility: hidden;
            transform: translateY(6px);
            transition: all 0.2s ease;
            pointer-events: none;
        }

        .notif-wrapper:hover .notif-hover-preview {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
            pointer-events: auto;
        }

        .notif-preview-header {
            padding: 0.6rem 0.85rem;
            background-color: #FDF7EF;
            border-bottom: 1px solid var(--pantas-border);
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 0.78rem;
            font-weight: 700;
            border-top-left-radius: 6px;
            border-top-right-radius: 6px;
        }

        .notif-preview-item {
            padding: 0.55rem 0.85rem;
            border-bottom: 1px solid #F3EAE0;
            font-size: 0.76rem;
        }

        .notif-preview-item:last-child {
            border-bottom: none;
        }

        .hero-panel {
            background-color: #FFFFFF;
            border-bottom: 1px solid var(--pantas-border);
            padding: 1.25rem 1.35rem;
        }

        .hero-title {
            font-size: 1.25rem;
            font-weight: 700;
        }

        .metric-number {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-weight: 700;
            font-size: 1.05rem;
            line-height: 1.2;
        }

        .metric-label {
            font-size: 0.76rem;
            color: #7A6659;
        }

        .numbered-badge {
            width: 21px;
            height: 21px;
            border-radius: 4px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 0.72rem;
            font-weight: 700;
            color: #FFFFFF;
            flex-shrink: 0;
        }

        .task-list-item {
            padding: 0.45rem 0;
            border-bottom: 1px solid #F3EAE0;
            font-size: 0.82rem;
        }

        .task-list-item:last-child {
            border-bottom: none;
        }

        .widget-card {
            background-color: #FFFFFF;
            border: 1px solid var(--pantas-border);
            border-top: 3px solid var(--pantas-border);
            border-radius: 6px;
            box-shadow: 0 2px 5px rgba(75, 46, 43, 0.03);
        }

        .widget-card.accent-top {
            border-top-color: var(--pantas-caramel);
        }

        .widget-header {
            padding: 0.75rem 1rem;
            border-bottom: 1px solid #F3EAE0;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .widget-header h6 {
            font-size: 0.88rem;
        }

        .widget-body {
            padding: 0.95rem 1rem;
        }

        .table-pantas thead th {
            background-color: var(--pantas-chestnut);
            color: var(--pantas-cream);
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 0.78rem;
            font-weight: 600;
            border-color: var(--pantas-chestnut);
            padding: 0.55rem 0.65rem;
        }

        .table-pantas tbody td {
            border-color: var(--pantas-border);
            font-size: 0.82rem;
            vertical-align: middle;
            padding: 0.5rem 0.65rem;
        }

        .table-pantas tbody tr:hover {
            background-color: #FDF7EF;
        }

        .btn-pantas {
            background-color: var(--pantas-caramel);
            border-color: var(--pantas-caramel);
            color: #FFFFFF;
            font-weight: 600;
            font-size: 0.82rem;
        }

        .btn-pantas:hover {
            background-color: var(--pantas-chestnut);
            border-color: var(--pantas-chestnut);
            color: #FFFFFF;
        }

        .badge-aman { background-color: #E6F4EA; color: #1E6B38; border: 1px solid #B7DFC2; font-size: 0.7rem; }
        .badge-peringatan { background-color: #FEF0D9; color: #9A5500; border: 1px solid #F7D098; font-size: 0.7rem; }
        .badge-bahaya { background-color: #FCE8E6; color: #A51D24; border: 1px solid #F4B8B4; font-size: 0.7rem; }
        .badge-netral { background-color: #F3ECE4; color: var(--pantas-chestnut); border: 1px solid var(--pantas-border); font-size: 0.7rem; }

        @media (max-width: 992px) {
            .sidebar { margin-left: calc(-1 * var(--sidebar-width)); }
            .main-wrapper { margin-left: 0; }
            body.sidebar-mobile-open .sidebar { margin-left: 0; }
        }
    </style>
</head>
<body>

@php
    $temuan_pecah_nota = $pecah_nota->filter(fn($item) => str_contains($item->status_audit_nota, 'Indikasi'));
    $temuan_lebih_rab  = $audit_rab->where('status_audit_harga', 'Melebihi Harga RAB');
    $jml_peringatan_nota = $temuan_pecah_nota->count();
    $jml_lebih_rab       = $temuan_lebih_rab->count();
    $total_notifikasi    = $jml_peringatan_nota + $jml_lebih_rab;
@endphp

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

    <ul class="sidebar-nav">
        <li class="nav-header">Navigasi Utama</li>
        <li>
            <div class="nav-link-item active" id="toggleDashboardMenu" role="button" aria-expanded="true">
                <span><i class="bi bi-grid-1x2-fill me-2"></i> Keuangan & Audit</span>
                <i class="bi bi-chevron-down chevron-icon"></i>
            </div>
            <ul class="sidebar-submenu" id="dashboardSubmenu">
                <li><a href="#bagian-ringkasan" class="active-sub">Ringkasan Kas & Grafik</a></li>
                <li><a href="#bagian-kas-nota">Kas Proyek & Nota Mitra</a></li>
                <li><a href="#bagian-audit">Audit RAB & Pecah Nota</a></li>
                <li><a href="#bagian-wilayah">Efisiensi & Pemerataan RW</a></li>
            </ul>
        </li>

        <li class="nav-header">Transaksi & Input</li>
        <li>
            <a href="#bagian-input" class="nav-link-item">
                <span><i class="bi bi-receipt-cutoff me-2"></i> Input RAB & Nota</span>
                <span class="badge rounded-pill" style="background-color: var(--pantas-caramel); font-size: 0.65rem;">CRUD</span>
            </a>
        </li>

        <li class="nav-header">Modul Lainnya</li>
        <li>
            <a href="{{ route('pantas.proyek') }}" class="nav-link-item">
                <span><i class="bi bi-house-heart-fill me-2"></i> Proyek & Bansos</span>
            </a>
        </li>
    </ul>
</aside>

<div class="main-wrapper">
    <!-- TOP HEADER BAR -->
    <header class="topbar d-flex justify-content-between align-items-center">
        <div class="d-flex align-items-center gap-3">
            <button class="btn-toggle-sidebar" id="btnToggleSidebar" type="button" title="Buka / Tutup Sidebar">
                <i class="bi bi-list fs-5"></i>
            </button>
            <input type="text" id="quickSearch" class="form-control form-control-sm border-0 bg-transparent" placeholder="Cari proyek, nota, atau toko..." style="width: 230px; font-size: 0.82rem;">
        </div>

        <div class="d-flex align-items-center gap-3">
            <span class="text-muted d-none d-md-inline" style="font-size: 0.8rem;">Selamat datang di <strong>PANTAS</strong> — Panel Keuangan & Audit.</span>

            <!-- IKON NOTIFIKASI: HOVER PREVIEW + KLIK BUKA MODAL -->
            <div class="notif-wrapper">
                <button type="button" class="notif-trigger position-relative" data-bs-toggle="modal" data-bs-target="#modalNotifikasiAudit" aria-label="Notifikasi Audit">
                    <i class="bi bi-bell-fill" style="font-size: 1rem;"></i>
                    @if($total_notifikasi > 0)
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill" style="background-color: var(--pantas-caramel); font-size: 0.62rem;">
                            {{ $total_notifikasi }}
                        </span>
                    @endif
                </button>

                <div class="notif-hover-preview">
                    <div class="notif-preview-header d-flex justify-content-between align-items-center">
                        <span>Preview Peringatan Audit</span>
                        <span class="badge rounded-pill" style="background-color: var(--pantas-caramel); font-size: 0.65rem;">{{ $total_notifikasi }} Temuan</span>
                    </div>

                    @if($total_notifikasi == 0)
                        <div class="notif-preview-item text-muted text-center py-3">
                            Tidak ada temuan pelanggaran anggaran maupun nota.
                        </div>
                    @else
                        @foreach($temuan_pecah_nota as $pn)
                        <div class="notif-preview-item">
                            <div class="d-flex align-items-start gap-2">
                                <i class="bi bi-exclamation-triangle-fill mt-1" style="color: var(--pantas-caramel);"></i>
                                <div>
                                    <div class="fw-bold text-dark">Indikasi Pecah Nota ({{ $pn->id_proyek }})</div>
                                    <div class="text-muted">{{ $pn->nama_toko }} • {{ $pn->jumlah_nota_hari_yang_sama }} nota tgl {{ $pn->tgl_belanja }}</div>
                                </div>
                            </div>
                        </div>
                        @endforeach

                        @foreach($temuan_lebih_rab as $rab)
                        <div class="notif-preview-item">
                            <div class="d-flex align-items-start gap-2">
                                <i class="bi bi-graph-up-arrow text-danger mt-1"></i>
                                <div>
                                    <div class="fw-bold text-dark">Melebihi Harga RAB ({{ $rab->kode_rab }})</div>
                                    <div class="text-muted">{{ $rab->nama_item_rab }} (Rp {{ number_format($rab->rata_rata_harga_toko, 0, ',', '.') }})</div>
                                </div>
                            </div>
                        </div>
                        @endforeach

                        <div class="p-2 text-center bg-light" style="border-bottom-left-radius: 8px; border-bottom-right-radius: 8px;">
                            <small class="fw-semibold" style="color: var(--pantas-chestnut); font-size: 0.72rem;">Klik lonceng untuk membuka detail modal</small>
                        </div>
                    @endif
                </div>
            </div>

            <span class="fw-semibold" style="color: var(--pantas-espresso); font-size: 0.8rem;">
                <i class="bi bi-geo-alt-fill me-1" style="color: var(--pantas-caramel);"></i>RW 01–04
            </span>
        </div>
    </header>

    @if(session('sukses'))
        <div class="alert alert-success rounded-0 mb-0 border-0 border-bottom py-2" style="font-size: 0.84rem;">
            <i class="bi bi-check-circle-fill me-2"></i>{{ session('sukses') }}
        </div>
    @endif

    <section class="hero-panel" id="bagian-ringkasan">
        <div class="row g-3 align-items-center">
            <div class="col-lg-3">
                <h1 class="hero-title mb-1">Panel Keuangan RW</h1>
                <p class="text-muted mb-2" style="font-size: 0.78rem; line-height: 1.4;">
                    Terdapat <strong>{{ $kas_proyek->count() }} proyek</strong> aktif dan <strong>{{ $total_notifikasi }} catatan audit</strong> yang perlu dipantau.
                </p>

                <div class="task-list-item d-flex align-items-center justify-content-between gap-2">
                    <div class="d-flex align-items-center gap-2">
                        <span class="numbered-badge" style="background-color: var(--pantas-caramel);">1</span>
                        <span>Audit Pecah Nota</span>
                    </div>
                    <span class="text-muted fw-semibold" style="font-size: 0.76rem;">{{ $jml_peringatan_nota }} temuan</span>
                </div>
                <div class="task-list-item d-flex align-items-center justify-content-between gap-2">
                    <div class="d-flex align-items-center gap-2">
                        <span class="numbered-badge" style="background-color: var(--pantas-chestnut);">2</span>
                        <span>Harga Melebihi RAB</span>
                    </div>
                    <span class="text-muted fw-semibold" style="font-size: 0.76rem;">{{ $jml_lebih_rab }} item</span>
                </div>
                <div class="task-list-item d-flex align-items-center justify-content-between gap-2">
                    <div class="d-flex align-items-center gap-2">
                        <span class="numbered-badge" style="background-color: var(--pantas-espresso);">3</span>
                        <span>Nota Toko Tercatat</span>
                    </div>
                    <span class="text-muted fw-semibold" style="font-size: 0.76rem;">{{ $rincian_nota->count() }} transaksi</span>
                </div>
                <div class="task-list-item d-flex align-items-center justify-content-between gap-2">
                    <div class="d-flex align-items-center gap-2">
                        <span class="numbered-badge" style="background-color: #A87C58;">4</span>
                        <span>Cakupan Wilayah</span>
                    </div>
                    <span class="text-muted fw-semibold" style="font-size: 0.76rem;">{{ $pemerataan_rw->count() }} RT/RW</span>
                </div>
            </div>

            <div class="col-lg-6">
                <div style="height: 165px;">
                    <canvas id="kasAreaChart"></canvas>
                </div>
                <div class="row text-center mt-2 pt-2 border-top" style="border-color: #F3EAE0 !important;">
                    <div class="col-4">
                        <div class="metric-number">Rp {{ number_format($rekap_global->total_kas_tunai_masuk_rp, 0, ',', '.') }}</div>
                        <div class="metric-label">Kas Tunai Masuk RW</div>
                    </div>
                    <div class="col-4">
                        <div class="metric-number">Rp {{ number_format($rekap_global->total_belanja_material_rp, 0, ',', '.') }}</div>
                        <div class="metric-label">Total Belanja Material</div>
                    </div>
                    <div class="col-4">
                        <div class="metric-number" style="color: var(--pantas-caramel);">Rp {{ number_format($rekap_global->saldo_kas_bersih_rw_rp, 0, ',', '.') }}</div>
                        <div class="metric-label">Saldo Kas Bersih RW</div>
                    </div>
                </div>
            </div>

            <div class="col-lg-3">
                <h6 class="fw-bold mb-1" style="font-size: 0.88rem;">Serapan & Progres Proyek</h6>
                <p class="text-muted mb-2" style="font-size: 0.75rem; line-height: 1.35;">Perbandingan persentase dana terkumpul terhadap progres fisik.</p>

                <div class="row text-center g-2">
                    @foreach($kesenjangan->take(2) as $idx => $ks)
                    <div class="col-6">
                        <div style="height: 82px; position: relative;">
                            <canvas id="donutProyek{{ $idx }}"></canvas>
                        </div>
                        <div class="fw-bold mt-1" style="font-size: 0.78rem;">{{ $ks->id_proyek }}</div>
                        <div class="text-muted" style="font-size: 0.7rem;">Dana {{ $ks->persen_dana_terkumpul }}% | Fisik {{ $ks->persen_progres_fisik }}%</div>
                    </div>
                    @endforeach
                </div>
                <p class="text-muted mt-2 mb-0" style="font-size: 0.74rem;">
                    Donasi non-tunai terverifikasi: <strong>Rp {{ number_format($rekap_global->total_donasi_non_tunai_rp ?? 0, 0, ',', '.') }}</strong>.
                </p>
            </div>
        </div>
    </section>

    <div class="container-fluid p-3 p-md-4">

        <div class="row g-3 mb-4">
            <div class="col-lg-4">
                <div class="widget-card accent-top h-100">
                    <div class="widget-header">
                        <h6 class="fw-bold mb-0">Kas Transparan Proyek</h6>
                        <span class="badge rounded-pill" style="background-color: var(--pantas-caramel); font-size: 0.68rem;">Fitur #11</span>
                    </div>
                    <div class="widget-body">
                        @foreach($kas_proyek as $k)
                        <div class="d-flex justify-content-between align-items-center py-2 border-bottom" style="border-color: #F3EAE0 !important;">
                            <div>
                                <div class="fw-semibold" style="font-size: 0.82rem;">{{ $k->nama_proyek_bedah_rumah }}</div>
                                <small class="text-muted" style="font-size: 0.74rem;">Masuk: Rp {{ number_format($k->total_donasi_tunai_rp, 0, ',', '.') }}</small>
                            </div>
                            <div class="text-end">
                                <span class="fw-bold" style="color: var(--pantas-chestnut); font-size: 0.82rem;">Rp {{ number_format($k->saldo_kas_proyek_rp, 0, ',', '.') }}</span>
                                <div class="text-muted" style="font-size: 0.68rem;">Sisa Kas</div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="widget-card h-100">
                    <div class="widget-header">
                        <h6 class="fw-bold mb-0">Audit Pecah Nota Toko</h6>
                        <span class="badge badge-peringatan">{{ $jml_peringatan_nota }} Peringatan</span>
                    </div>
                    <div class="widget-body">
                        @foreach($pecah_nota as $pn)
                        <div class="py-2 border-bottom" style="border-color: #F3EAE0 !important;">
                            <div class="d-flex justify-content-between">
                                <strong style="font-size: 0.82rem;">{{ $pn->nama_toko }} ({{ $pn->id_proyek }})</strong>
                                <small class="text-muted" style="font-size: 0.74rem;">{{ $pn->tgl_belanja }}</small>
                            </div>
                            <div class="d-flex justify-content-between align-items-center mt-1">
                                <small class="text-muted" style="font-size: 0.74rem;">{{ $pn->jumlah_nota_hari_yang_sama }} nota • Rp {{ number_format($pn->total_nominal_gabungan_rp, 0, ',', '.') }}</small>
                                <span class="badge {{ str_contains($pn->status_audit_nota, 'Indikasi') ? 'badge-peringatan' : 'badge-aman' }}">
                                    {{ str_contains($pn->status_audit_nota, 'Indikasi') ? 'Indikasi Pecah Nota' : 'Normal' }}
                                </span>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="widget-card h-100">
                    <div class="widget-header">
                        <h6 class="fw-bold mb-0">Efisiensi Renovasi / m²</h6>
                        <span class="badge badge-netral">Fitur #18</span>
                    </div>
                    <div class="widget-body">
                        @foreach($efisiensi_m2 as $ef)
                        <div class="py-2 border-bottom" style="border-color: #F3EAE0 !important;">
                            <div class="fw-semibold" style="font-size: 0.82rem;">{{ $ef->nama_proyek_bedah_rumah }}</div>
                            <div class="d-flex justify-content-between align-items-center mt-1">
                                <small class="text-muted" style="font-size: 0.74rem;">Luas: {{ $ef->luas_bangunan_m2 }} m²</small>
                                <span class="fw-bold" style="color: var(--pantas-espresso); font-size: 0.82rem;">Rp {{ number_format($ef->biaya_renovasi_per_m2_rp, 0, ',', '.') }} / m²</span>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-3 mb-4" id="bagian-kas-nota">
            <div class="col-12">
                <div class="widget-card">
                    <div class="widget-header">
                        <h6 class="fw-bold mb-0">Rincian Nota Belanja & Mitra Toko Bangunan (Fitur #12)</h6>
                    </div>
                    <div class="widget-body table-responsive">
                        <table class="table table-pantas table-bordered mb-0 searchable-table">
                            <thead>
                                <tr>
                                    <th>No. Nota</th>
                                    <th>Tanggal</th>
                                    <th>Toko Mitra</th>
                                    <th>Proyek</th>
                                    <th>Item Material</th>
                                    <th>Qty</th>
                                    <th>Harga Riil</th>
                                    <th>Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($rincian_nota as $rn)
                                <tr>
                                    <td class="fw-bold">{{ $rn->no_nota }}</td>
                                    <td>{{ $rn->tgl_belanja }}</td>
                                    <td>{{ $rn->nama_toko }}</td>
                                    <td>{{ $rn->nama_proyek_bedah_rumah }}</td>
                                    <td>{{ $rn->nama_item_rab }}</td>
                                    <td>{{ $rn->qty_belanja }}</td>
                                    <td>Rp {{ number_format($rn->harga_satuan_riil, 0, ',', '.') }}</td>
                                    <td class="fw-bold">Rp {{ number_format($rn->subtotal_belanja_rp, 0, ',', '.') }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-3 mb-4" id="bagian-audit">
            <div class="col-lg-7">
                <div class="widget-card h-100">
                    <div class="widget-header">
                        <h6 class="fw-bold mb-0">Audit Anggaran RAB & Evaluasi Harga Satuan (Fitur #13)</h6>
                    </div>
                    <div class="widget-body table-responsive">
                        <table class="table table-pantas table-bordered mb-0 searchable-table">
                            <thead>
                                <tr>
                                    <th>Kode</th>
                                    <th>Item Material</th>
                                    <th>Harga RAB</th>
                                    <th>Rata-rata Toko</th>
                                    <th>Status Audit</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($audit_rab as $a)
                                <tr>
                                    <td class="fw-bold">{{ $a->kode_rab }}</td>
                                    <td>
                                        <div>{{ $a->nama_item_rab }}</div>
                                        <small class="text-muted" style="font-size: 0.72rem;">{{ $a->nama_proyek_bedah_rumah }}</small>
                                    </td>
                                    <td>Rp {{ number_format($a->harga_satuan_rab, 0, ',', '.') }}</td>
                                    <td>Rp {{ number_format($a->rata_rata_harga_toko, 0, ',', '.') }}</td>
                                    <td>
                                        @if($a->status_audit_harga == 'Melebihi Harga RAB')
                                            <span class="badge badge-bahaya">{{ $a->status_audit_harga }}</span>
                                        @elseif($a->status_audit_harga == 'Belum Dibeli')
                                            <span class="badge badge-netral">{{ $a->status_audit_harga }}</span>
                                        @else
                                            <span class="badge badge-aman">{{ $a->status_audit_harga }}</span>
                                        @endif
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="col-lg-5" id="bagian-wilayah">
                <div class="widget-card h-100">
                    <div class="widget-header">
                        <h6 class="fw-bold mb-0">Pemerataan Bantuan Wilayah RT/RW (Fitur #20)</h6>
                    </div>
                    <div class="widget-body table-responsive">
                        <table class="table table-pantas table-bordered mb-0 searchable-table">
                            <thead>
                                <tr>
                                    <th>RW / RT</th>
                                    <th>Survei</th>
                                    <th>RTLH</th>
                                    <th>Bedah Rumah</th>
                                    <th>Bansos</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($pemerataan_rw as $rw)
                                <tr>
                                    <td class="fw-bold">{{ $rw->rw }} / {{ $rw->rt }}</td>
                                    <td>{{ $rw->jumlah_kk_disurvei }} KK</td>
                                    <td>{{ $rw->jumlah_rumah_rtlh }}</td>
                                    <td>{{ $rw->jumlah_proyek_bedah_rumah }}</td>
                                    <td>{{ $rw->jumlah_penyaluran_bansos }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-3" id="bagian-input">
            <div class="col-lg-6">
                <div class="widget-card accent-top h-100">
                    <div class="widget-header">
                        <h6 class="fw-bold mb-0"><i class="bi bi-plus-square me-2" style="color: var(--pantas-caramel);"></i>Tambah Item Kebutuhan RAB</h6>
                    </div>
                    <div class="widget-body">
                        <form action="{{ route('pantas.rab.store') }}" method="POST">
                            @csrf
                            <div class="row g-2 mb-2">
                                <div class="col-md-4">
                                    <label class="form-label small fw-semibold mb-1">Kode RAB</label>
                                    <input type="text" name="kode_rab" class="form-control form-control-sm" placeholder="RAB-06" required>
                                </div>
                                <div class="col-md-8">
                                    <label class="form-label small fw-semibold mb-1">Proyek Bedah Rumah</label>
                                    <select name="id_proyek" class="form-select form-select-sm" required>
                                        @foreach($daftar_proyek as $p)
                                            <option value="{{ $p->id_proyek }}">{{ $p->id_proyek }} - {{ $p->nama_proyek_bedah_rumah }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="row g-2 mb-2">
                                <div class="col-md-5">
                                    <label class="form-label small fw-semibold mb-1">Kategori RAB</label>
                                    <select name="kategori_rab" class="form-select form-select-sm" required>
                                        <option value="Material Struktur">Material Struktur</option>
                                        <option value="Material Atap">Material Atap</option>
                                        <option value="Sanitasi & MCK">Sanitasi & MCK</option>
                                        <option value="Pembongkaran & Angkut Puing">Pembongkaran & Angkut Puing</option>
                                    </select>
                                </div>
                                <div class="col-md-7">
                                    <label class="form-label small fw-semibold mb-1">Nama Item Material</label>
                                    <input type="text" name="nama_item_rab" class="form-control form-control-sm" placeholder="Contoh: Pasir Pasang 1 Rit" required>
                                </div>
                            </div>
                            <div class="row g-2 mb-3">
                                <div class="col-md-4">
                                    <label class="form-label small fw-semibold mb-1">Satuan</label>
                                    <input type="text" name="satuan_rab" class="form-control form-control-sm" placeholder="Sak / Rit" required>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label small fw-semibold mb-1">Qty RAB</label>
                                    <input type="number" name="qty_rab" class="form-control form-control-sm" min="1" required>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label small fw-semibold mb-1">Harga Satuan (Rp)</label>
                                    <input type="number" name="harga_satuan_rab" class="form-control form-control-sm" min="1000" required>
                                </div>
                            </div>
                            <button type="submit" class="btn btn-pantas btn-sm w-100">Simpan Item RAB</button>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="widget-card accent-top h-100">
                    <div class="widget-header">
                        <h6 class="fw-bold mb-0"><i class="bi bi-receipt me-2" style="color: var(--pantas-caramel);"></i>Catat Nota Belanja Toko Mitra</h6>
                    </div>
                    <div class="widget-body">
                        <form action="{{ route('pantas.nota.store') }}" method="POST">
                            @csrf
                            <div class="row g-2 mb-2">
                                <div class="col-md-6">
                                    <label class="form-label small fw-semibold mb-1">Nomor Nota</label>
                                    <input type="text" name="no_nota" class="form-control form-control-sm" placeholder="NT-2602-01" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-semibold mb-1">Tanggal Belanja</label>
                                    <input type="date" name="tgl_belanja" class="form-control form-control-sm" required>
                                </div>
                            </div>
                            <div class="row g-2 mb-2">
                                <div class="col-md-6">
                                    <label class="form-label small fw-semibold mb-1">Proyek Bedah Rumah</label>
                                    <select name="id_proyek" class="form-select form-select-sm" required>
                                        @foreach($daftar_proyek as $p)
                                            <option value="{{ $p->id_proyek }}">{{ $p->id_proyek }} - {{ $p->nama_proyek_bedah_rumah }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-semibold mb-1">Toko Mitra</label>
                                    <select name="id_toko" class="form-select form-select-sm" required>
                                        @foreach($daftar_toko as $t)
                                            <option value="{{ $t->id_toko }}">{{ $t->nama_toko }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="row g-2 mb-3">
                                <div class="col-md-6">
                                    <label class="form-label small fw-semibold mb-1">Item RAB Dibeli</label>
                                    <select name="kode_rab" class="form-select form-select-sm" required>
                                        @foreach($daftar_rab as $r)
                                            <option value="{{ $r->kode_rab }}">{{ $r->kode_rab }} - {{ $r->nama_item_rab }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label small fw-semibold mb-1">Qty Beli</label>
                                    <input type="number" name="qty_belanja" class="form-control form-control-sm" min="1" required>
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label small fw-semibold mb-1">Harga Riil</label>
                                    <input type="number" name="harga_satuan_riil" class="form-control form-control-sm" min="1000" required>
                                </div>
                            </div>
                            <button type="submit" class="btn btn-pantas btn-sm w-100">Simpan Nota Belanja</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalNotifikasiAudit" tabindex="-1" aria-labelledby="modalNotifikasiAuditLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content" style="border: 1px solid var(--pantas-border); border-top: 4px solid var(--pantas-caramel);">
            <div class="modal-header" style="background-color: #FDF7EF; border-bottom-color: var(--pantas-border);">
                <h6 class="modal-title fw-bold" id="modalNotifikasiAuditLabel">
                    <i class="bi bi-bell-fill me-2" style="color: var(--pantas-caramel);"></i>Pusat Notifikasi & Temuan Audit Keuangan PANTAS
                </h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                @if($total_notifikasi == 0)
                    <div class="text-center py-4 text-muted">
                        <i class="bi bi-check-circle fs-2 text-success d-block mb-2"></i>
                        Seluruh transaksi nota belanja dan anggaran RAB berada dalam batas wajar.
                    </div>
                @else
                    <div class="mb-4">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="fw-bold small" style="color: var(--pantas-espresso);">1. Deteksi Pecah Nota (Split-Receipt Audit)</span>
                            <span class="badge badge-peringatan">{{ $jml_peringatan_nota }} Indikasi</span>
                        </div>
                        @forelse($temuan_pecah_nota as $pn)
                            <div class="p-3 rounded mb-2" style="background-color: #FFF8F0; border: 1px solid var(--pantas-border);">
                                <div class="d-flex justify-content-between align-items-center">
                                    <strong>{{ $pn->nama_proyek_bedah_rumah }} ({{ $pn->id_proyek }})</strong>
                                    <span class="badge badge-peringatan">{{ $pn->jumlah_nota_hari_yang_sama }} Nota di Hari Sama</span>
                                </div>
                                <div class="small text-muted mt-1">
                                    Toko Mitra: <strong>{{ $pn->nama_toko }}</strong> • Tanggal: <strong>{{ $pn->tgl_belanja }}</strong> • Total Gabungan: <strong>Rp {{ number_format($pn->total_nominal_gabungan_rp, 0, ',', '.') }}</strong>
                                </div>
                            </div>
                        @empty
                            <p class="small text-muted mb-0">Tidak ada indikasi pecah nota.</p>
                        @endforelse
                    </div>

                    <div>
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="fw-bold small" style="color: var(--pantas-espresso);">2. Evaluasi Harga Material Melebihi RAB</span>
                            <span class="badge badge-bahaya">{{ $jml_lebih_rab }} Item</span>
                        </div>
                        @forelse($temuan_lebih_rab as $rab)
                            <div class="p-3 rounded mb-2" style="background-color: #FFF8F0; border: 1px solid var(--pantas-border);">
                                <div class="d-flex justify-content-between align-items-center">
                                    <strong>{{ $rab->kode_rab }} — {{ $rab->nama_item_rab }}</strong>
                                    <span class="badge badge-bahaya">Melebihi RAB</span>
                                </div>
                                <div class="small text-muted mt-1">
                                    Proyek: {{ $rab->nama_proyek_bedah_rumah }} • Standar RAB: <strong>Rp {{ number_format($rab->harga_satuan_rab, 0, ',', '.') }}</strong> • Rata-rata Toko: <strong class="text-danger">Rp {{ number_format($rab->rata_rata_harga_toko, 0, ',', '.') }}</strong>
                                </div>
                            </div>
                        @empty
                            <p class="small text-muted mb-0">Semua harga belanja sesuai atau lebih hemat dari RAB.</p>
                        @endforelse
                    </div>
                @endif
            </div>
            <div class="modal-footer" style="background-color: #FDF7EF; border-top-color: var(--pantas-border);">
                <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-dismiss="modal">Tutup</button>
                <a href="#bagian-audit" class="btn btn-sm btn-pantas" id="btnKeTabelAudit">Lihat Tabel Audit Lengkap</a>
            </div>
        </div>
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

    const toggleDashboardBtn = document.getElementById('toggleDashboardMenu');
    const dashboardSubmenu   = document.getElementById('dashboardSubmenu');

    toggleDashboardBtn.addEventListener('click', function () {
        const isClosed = dashboardSubmenu.classList.toggle('closed');
        toggleDashboardBtn.classList.toggle('collapsed', isClosed);
        toggleDashboardBtn.setAttribute('aria-expanded', !isClosed);
    });

    document.querySelectorAll('#dashboardSubmenu a').forEach(link => {
        link.addEventListener('click', function () {
            document.querySelectorAll('#dashboardSubmenu a').forEach(el => el.classList.remove('active-sub'));
            this.classList.add('active-sub');
        });
    });

    document.getElementById('btnKeTabelAudit').addEventListener('click', function () {
        const modalEl = document.getElementById('modalNotifikasiAudit');
        const modalInstance = bootstrap.Modal.getInstance(modalEl);
        if (modalInstance) modalInstance.hide();
    });

    document.getElementById('quickSearch').addEventListener('keyup', function () {
        const keyword = this.value.toLowerCase();
        document.querySelectorAll('.searchable-table tbody tr').forEach(row => {
            row.style.display = row.textContent.toLowerCase().includes(keyword) ? '' : 'none';
        });
    });

    const proyekLabels = @json($kas_proyek->pluck('id_proyek'));
    const donasiMasuk  = @json($kas_proyek->pluck('total_donasi_tunai_rp'));
    const belanjaToko  = @json($kas_proyek->pluck('total_belanja_material_rp'));

    new Chart(document.getElementById('kasAreaChart'), {
        type: 'line',
        data: {
            labels: proyekLabels,
            datasets: [
                {
                    label: 'Donasi Tunai Masuk (Rp)',
                    data: donasiMasuk,
                    borderColor: '#C08552',
                    backgroundColor: 'rgba(192, 133, 82, 0.28)',
                    fill: true,
                    tension: 0.4
                },
                {
                    label: 'Belanja Material Toko (Rp)',
                    data: belanjaToko,
                    borderColor: '#4B2E2B',
                    backgroundColor: 'rgba(75, 46, 43, 0.22)',
                    fill: true,
                    tension: 0.4
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { position: 'top', labels: { boxWidth: 10, font: { size: 10 } } } },
            scales: {
                y: { beginAtZero: true, grid: { color: '#F3EAE0' }, ticks: { font: { size: 9.5 } } },
                x: { grid: { display: false }, ticks: { font: { size: 10 } } }
            }
        }
    });

    const kesenjanganData = @json($kesenjangan->take(2)->values());
    kesenjanganData.forEach((item, idx) => {
        const canvas = document.getElementById('donutProyek' + idx);
        if (!canvas) return;
        const terkumpul = Math.min(100, parseFloat(item.persen_dana_terkumpul) || 0);
        new Chart(canvas, {
            type: 'doughnut',
            data: {
                labels: ['Terkumpul', 'Sisa Kebutuhan'],
                datasets: [{
                    data: [terkumpul, Math.max(0, 100 - terkumpul)],
                    backgroundColor: [idx === 0 ? '#C08552' : '#8C5A3C', '#EADBC8'],
                    borderWidth: 0
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '68%',
                plugins: { legend: { display: false } }
            }
        });
    });
</script>
</body>
</html>