<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PANTAS — Dashboard Proyek, Patungan & Bansos</title>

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
        body.sidebar-collapsed .sidebar { margin-left: calc(-1 * var(--sidebar-width)); }
        body.sidebar-collapsed .main-wrapper { margin-left: 0; }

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

        .sidebar-nav { padding: 0.5rem 0; list-style: none; margin: 0; }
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
        .sidebar-nav .nav-link-item:hover { background-color: var(--pantas-espresso-dark); color: var(--pantas-cream); }
        .sidebar-nav .nav-link-item.active {
            background-color: var(--pantas-espresso-dark);
            color: #FFFFFF;
            border-left-color: var(--pantas-caramel);
            font-weight: 600;
        }
        .chevron-icon { transition: transform 0.25s ease; font-size: 0.75rem; }
        .nav-link-item.collapsed .chevron-icon { transform: rotate(-90deg); }

        .sidebar-submenu {
            background-color: #321D1B;
            padding: 0.25rem 0;
            list-style: none;
            overflow: hidden;
            max-height: 240px;
            transition: max-height 0.28s ease, padding 0.28s ease;
        }
        .sidebar-submenu.closed { max-height: 0; padding-top: 0; padding-bottom: 0; }
        .sidebar-submenu a {
            display: block;
            padding: 0.42rem 1rem 0.42rem 2.45rem;
            color: #C7B19E;
            text-decoration: none;
            font-size: 0.8rem;
            transition: color 0.15s;
        }
        .sidebar-submenu a:hover, .sidebar-submenu a.active-sub { color: #FFFFFF; font-weight: 600; }

        .main-wrapper { margin-left: var(--sidebar-width); min-height: 100vh; transition: margin-left 0.25s ease; }
        .topbar { background-color: #FFFFFF; border-bottom: 1px solid var(--pantas-border); padding: 0.55rem 1.25rem; }
        .btn-toggle-sidebar {
            background-color: var(--pantas-caramel);
            color: #FFFFFF;
            border: none;
            border-radius: 5px;
            padding: 0.3rem 0.6rem;
            line-height: 1;
        }
        .btn-toggle-sidebar:hover { background-color: var(--pantas-chestnut); color: #FFFFFF; }

        .hero-panel { background-color: #FFFFFF; border-bottom: 1px solid var(--pantas-border); padding: 1.25rem 1.35rem; }
        .hero-title { font-size: 1.25rem; font-weight: 700; }
        .metric-number { font-family: 'Plus Jakarta Sans', sans-serif; font-weight: 700; font-size: 1.05rem; line-height: 1.2; }
        .metric-label { font-size: 0.76rem; color: #7A6659; }
        .numbered-badge {
            width: 21px; height: 21px; border-radius: 4px;
            display: inline-flex; align-items: center; justify-content: center;
            font-size: 0.72rem; font-weight: 700; color: #FFFFFF; flex-shrink: 0;
        }
        .task-list-item { padding: 0.45rem 0; border-bottom: 1px solid #F3EAE0; font-size: 0.82rem; }
        .task-list-item:last-child { border-bottom: none; }

        .widget-card {
            background-color: #FFFFFF;
            border: 1px solid var(--pantas-border);
            border-top: 3px solid var(--pantas-border);
            border-radius: 6px;
            box-shadow: 0 2px 5px rgba(75, 46, 43, 0.03);
        }
        .widget-card.accent-top { border-top-color: var(--pantas-caramel); }
        .widget-header {
            padding: 0.75rem 1rem;
            border-bottom: 1px solid #F3EAE0;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .widget-header h6 { font-size: 0.88rem; }
        .widget-body { padding: 0.95rem 1rem; }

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
        .table-pantas tbody tr:hover { background-color: #FDF7EF; }

        .btn-pantas {
            background-color: var(--pantas-caramel);
            border-color: var(--pantas-caramel);
            color: #FFFFFF;
            font-weight: 600;
            font-size: 0.82rem;
        }
        .btn-pantas:hover { background-color: var(--pantas-chestnut); border-color: var(--pantas-chestnut); color: #FFFFFF; }

        .progress-pantas { height: 8px; background-color: #F3EAE0; border-radius: 999px; }
        .progress-pantas .progress-bar { background-color: var(--pantas-caramel); }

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
    $total_target_rab    = $progres_patungan->sum('target_rab_total');
    $total_patungan      = $progres_patungan->sum('total_patungan_terkumpul');
    $total_bansos_rp     = $distribusi_bansos->sum('nominal_bansos_rp');
    $jml_proyek_molor    = $progres_fisik->where('status_jadwal', 'Terlambat')->count();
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
                <span><i class="bi bi-grid-1x2-fill me-2"></i> Proyek & Bansos</span>
                <i class="bi bi-chevron-down chevron-icon"></i>
            </div>
            <ul class="sidebar-submenu" id="dashboardSubmenu">
                <li><a href="#bagian-ringkasan" class="active-sub">Ringkasan Patungan & Fisik</a></li>
                <li><a href="#bagian-patungan">Patungan & Komposisi Donasi</a></li>
                <li><a href="#bagian-material-tukang">Kekurangan RAB & Tukang</a></li>
                <li><a href="#bagian-fisik-bansos">Milestone, Serah Terima & Bansos</a></li>
            </ul>
        </li>

        <li class="nav-header">Transaksi & Input</li>
        <li>
            <a href="#bagian-input" class="nav-link-item">
                <span><i class="bi bi-plus-circle me-2"></i> Input Proyek & Donasi</span>
                <span class="badge rounded-pill" style="background-color: var(--pantas-caramel); font-size: 0.65rem;">CRUD</span>
            </a>
        </li>

        <li class="nav-header">Modul Lainnya</li>
        <li>
            <a href="{{ route('pantas.keuangan') }}" class="nav-link-item">
                <span><i class="bi bi-wallet2 me-2"></i> Keuangan & Audit</span>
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
            <input type="text" id="quickSearch" class="form-control form-control-sm border-0 bg-transparent" placeholder="Cari proyek, material, tukang, atau penerima..." style="width: 260px; font-size: 0.82rem;">
        </div>

        <div class="d-flex align-items-center gap-3">
            <span class="text-muted d-none d-md-inline" style="font-size: 0.8rem;">Panel <strong>PANTAS</strong> — Patungan Bedah Rumah, Progres Fisik & Bansos.</span>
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

    <!-- HERO SUMMARY PANEL -->
    <section class="hero-panel" id="bagian-ringkasan">
        <div class="row g-3 align-items-center">
            <div class="col-lg-3">
                <h1 class="hero-title mb-1">Panel Proyek & Bansos</h1>
                <p class="text-muted mb-2" style="font-size: 0.78rem; line-height: 1.4;">
                    Memantau <strong>{{ $progres_patungan->count() }} proyek bedah rumah</strong> dan <strong>{{ $distribusi_bansos->count() }} penyaluran bansos</strong>.
                </p>

                <div class="task-list-item d-flex align-items-center justify-content-between gap-2">
                    <div class="d-flex align-items-center gap-2">
                        <span class="numbered-badge" style="background-color: var(--pantas-caramel);">1</span>
                        <span>Proyek Bedah Rumah</span>
                    </div>
                    <span class="text-muted fw-semibold" style="font-size: 0.76rem;">{{ $progres_patungan->count() }} unit</span>
                </div>
                <div class="task-list-item d-flex align-items-center justify-content-between gap-2">
                    <div class="d-flex align-items-center gap-2">
                        <span class="numbered-badge" style="background-color: var(--pantas-chestnut);">2</span>
                        <span>Jadwal Terlambat</span>
                    </div>
                    <span class="text-muted fw-semibold" style="font-size: 0.76rem;">{{ $jml_proyek_molor }} proyek</span>
                </div>
                <div class="task-list-item d-flex align-items-center justify-content-between gap-2">
                    <div class="d-flex align-items-center gap-2">
                        <span class="numbered-badge" style="background-color: var(--pantas-espresso);">3</span>
                        <span>Selesai Serah Terima</span>
                    </div>
                    <span class="text-muted fw-semibold" style="font-size: 0.76rem;">{{ $serah_terima->count() }} rumah</span>
                </div>
                <div class="task-list-item d-flex align-items-center justify-content-between gap-2">
                    <div class="d-flex align-items-center gap-2">
                        <span class="numbered-badge" style="background-color: #A87C58;">4</span>
                        <span>Bansos Tersalurkan</span>
                    </div>
                    <span class="text-muted fw-semibold" style="font-size: 0.76rem;">{{ $distribusi_bansos->count() }} paket</span>
                </div>
            </div>

            <div class="col-lg-6">
                <div style="height: 165px;">
                    <canvas id="patunganBarChart"></canvas>
                </div>
                <div class="row text-center mt-2 pt-2 border-top" style="border-color: #F3EAE0 !important;">
                    <div class="col-4">
                        <div class="metric-number">Rp {{ number_format($total_target_rab, 0, ',', '.') }}</div>
                        <div class="metric-label">Total Target RAB</div>
                    </div>
                    <div class="col-4">
                        <div class="metric-number" style="color: var(--pantas-caramel);">Rp {{ number_format($total_patungan, 0, ',', '.') }}</div>
                        <div class="metric-label">Patungan Terkumpul</div>
                    </div>
                    <div class="col-4">
                        <div class="metric-number">Rp {{ number_format($total_bansos_rp, 0, ',', '.') }}</div>
                        <div class="metric-label">Total Bansos Keluarga</div>
                    </div>
                </div>
            </div>

            <div class="col-lg-3">
                <h6 class="fw-bold mb-1" style="font-size: 0.88rem;">Progres Fisik Bangunan</h6>
                <p class="text-muted mb-2" style="font-size: 0.75rem; line-height: 1.35;">Persentase bobot milestone fisik yang sudah selesai (Fitur #15).</p>

                <div class="row text-center g-2">
                    @foreach($progres_fisik->take(2) as $idx => $pf)
                    <div class="col-6">
                        <div style="height: 82px; position: relative;">
                            <canvas id="donutFisik{{ $idx }}"></canvas>
                        </div>
                        <div class="fw-bold mt-1" style="font-size: 0.78rem;">{{ $pf->id_proyek }}</div>
                        <div class="text-muted" style="font-size: 0.7rem;">Fisik {{ $pf->persentase_fisik }}% • {{ $pf->status_jadwal }}</div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    <div class="container-fluid p-3 p-md-4">

        <!-- ROW 1: FITUR #5, #19, #6 -->
        <div class="row g-3 mb-4" id="bagian-patungan">
            <div class="col-lg-4">
                <div class="widget-card accent-top h-100">
                    <div class="widget-header">
                        <h6 class="fw-bold mb-0">Progres Patungan per Keluarga</h6>
                        <span class="badge rounded-pill" style="background-color: var(--pantas-caramel); font-size: 0.68rem;">Fitur #5 & #17</span>
                    </div>
                    <div class="widget-body">
                        @foreach($progres_patungan as $pp)
                        <div class="py-2 border-bottom" style="border-color: #F3EAE0 !important;">
                            <div class="d-flex justify-content-between align-items-center">
                                <strong style="font-size: 0.82rem;">{{ $pp->nama_proyek_bedah_rumah }}</strong>
                                <span class="badge {{ $pp->status_proyek == 'Selesai Serah Terima' ? 'badge-aman' : 'badge-peringatan' }}">
                                    {{ $pp->persentase_dana ?? 0 }}%
                                </span>
                            </div>
                            <small class="text-muted d-block mb-1" style="font-size: 0.74rem;">
                                Penerima: {{ $pp->nama_penerima }} • Terkumpul Rp {{ number_format($pp->total_patungan_terkumpul, 0, ',', '.') }} / Rp {{ number_format($pp->target_rab_total, 0, ',', '.') }}
                            </small>
                            <div class="progress progress-pantas mb-1">
                                <div class="progress-bar" style="width: {{ min(100, $pp->persentase_dana ?? 0) }}%"></div>
                            </div>
                            <div class="d-flex justify-content-between align-items-center mt-1">
                                <small class="text-muted" style="font-size: 0.72rem;">Kurang: Rp {{ number_format($pp->sisa_kekurangan_dana, 0, ',', '.') }}</small>
                                @if($pp->status_proyek !== 'Selesai Serah Terima')
                                    <form action="{{ route('pantas.proyek.selesai', $pp->id_proyek) }}" method="POST" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-outline-success btn-sm py-0 px-2" style="font-size: 0.7rem;" onclick="return confirm('Tandai proyek {{ $pp->id_proyek }} Selesai Serah Terima?')">
                                            Serah Terima
                                        </button>
                                    </form>
                                @else
                                    <span class="badge badge-aman">Selesai Serah Terima</span>
                                @endif
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="widget-card h-100">
                    <div class="widget-header">
                        <h6 class="fw-bold mb-0">Kecepatan Penggalangan Dana</h6>
                        <span class="badge badge-netral">Fitur #19</span>
                    </div>
                    <div class="widget-body">
                        @foreach($kecepatan_dana as $kd)
                        <div class="py-2 border-bottom" style="border-color: #F3EAE0 !important;">
                            <div class="fw-semibold" style="font-size: 0.82rem;">{{ $kd->nama_proyek_bedah_rumah }}</div>
                            <div class="d-flex justify-content-between align-items-center mt-1">
                                <small class="text-muted" style="font-size: 0.74rem;">Rata-rata: <strong>Rp {{ number_format($kd->rata_rata_dana_per_hari, 0, ',', '.') }}/hari</strong> ({{ $kd->hari_berjalan }} hr)</small>
                                @if($kd->sisa_kekurangan_dana == 0)
                                    <span class="badge badge-aman">Dana Terpenuhi</span>
                                @elseif(is_null($kd->estimasi_hari_terpenuhi))
                                    <span class="badge badge-bahaya">Belum Ada Dana</span>
                                @else
                                    <span class="badge badge-peringatan">± {{ $kd->estimasi_hari_terpenuhi }} hari lagi</span>
                                @endif
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="widget-card h-100">
                    <div class="widget-header">
                        <h6 class="fw-bold mb-0">Komposisi Sumbangan Warga</h6>
                        <span class="badge badge-netral">Fitur #6</span>
                    </div>
                    <div class="widget-body">
                        @foreach($komposisi_donasi as $km)
                        <div class="py-2 border-bottom" style="border-color: #F3EAE0 !important;">
                            <div class="fw-semibold mb-1" style="font-size: 0.82rem;">{{ $km->nama_proyek_bedah_rumah }}</div>
                            <div class="row g-1" style="font-size: 0.73rem;">
                                <div class="col-6 text-muted">Tunai: <strong class="text-dark">Rp {{ number_format($km->total_uang_tunai, 0, ',', '.') }}</strong></div>
                                <div class="col-6 text-muted">Material: <strong class="text-dark">Rp {{ number_format($km->total_material_fisik, 0, ',', '.') }}</strong></div>
                                <div class="col-6 text-muted">Tenaga: <strong class="text-dark">Rp {{ number_format($km->total_tenaga_kerja, 0, ',', '.') }}</strong></div>
                                <div class="col-6 text-muted">Sembako: <strong class="text-dark">Rp {{ number_format($km->total_sembako, 0, ',', '.') }}</strong></div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        <!-- ROW 2: FITUR #7 & #21 -->
        <div class="row g-3 mb-4" id="bagian-material-tukang">
            <div class="col-lg-6">
                <div class="widget-card h-100">
                    <div class="widget-header">
                        <h6 class="fw-bold mb-0">Daftar Kekurangan Kebutuhan Material RAB (Fitur #7)</h6>
                    </div>
                    <div class="widget-body table-responsive">
                        <table class="table table-pantas table-bordered mb-0 searchable-table">
                            <thead>
                                <tr>
                                    <th>Proyek</th>
                                    <th>Item Material</th>
                                    <th>RAB</th>
                                    <th>Terpenuhi</th>
                                    <th>Kurang</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($kekurangan_rab as $kr)
                                <tr>
                                    <td class="fw-bold">{{ $kr->id_proyek }}</td>
                                    <td>
                                        <div>{{ $kr->nama_item_rab }}</div>
                                        <small class="text-muted" style="font-size: 0.72rem;">{{ $kr->kategori_rab }}</small>
                                    </td>
                                    <td>{{ $kr->jumlah_rencana_rab }} {{ $kr->satuan_rab }}</td>
                                    <td>{{ $kr->jumlah_terpenuhi }} {{ $kr->satuan_rab }}</td>
                                    <td>
                                        @if($kr->sisa_kekurangan == 0)
                                            <span class="badge badge-aman">Terpenuhi</span>
                                        @else
                                            <span class="badge badge-peringatan">Kurang {{ $kr->sisa_kekurangan }} {{ $kr->satuan_rab }}</span>
                                        @endif
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="widget-card h-100">
                    <div class="widget-header">
                        <h6 class="fw-bold mb-0">Evaluasi Kinerja Tukang & Deadline (Fitur #21)</h6>
                    </div>
                    <div class="widget-body table-responsive">
                        <table class="table table-pantas table-bordered mb-0 searchable-table">
                            <thead>
                                <tr>
                                    <th>Ketua Tukang</th>
                                    <th>Proyek</th>
                                    <th>Fisik</th>
                                    <th>Sisa Hari</th>
                                    <th>Predikat</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($kinerja_tukang as $kt)
                                <tr>
                                    <td>
                                        <div class="fw-bold">{{ $kt->nama_ketua_tukang }}</div>
                                        <small class="text-muted" style="font-size: 0.72rem;">{{ $kt->keahlian_tukang }}</small>
                                    </td>
                                    <td>{{ $kt->id_proyek }}</td>
                                    <td>{{ $kt->progres_fisik_persen }}%</td>
                                    <td>{{ $kt->sisa_hari_deadline }} hr</td>
                                    <td>
                                        @if($kt->predikat_kinerja == 'Selesai Tepat Waktu' || $kt->predikat_kinerja == 'On-Track')
                                            <span class="badge badge-aman">{{ $kt->predikat_kinerja }}</span>
                                        @else
                                            <span class="badge badge-bahaya">{{ $kt->predikat_kinerja }}</span>
                                        @endif
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- ROW 3: FITUR #15, #10, #17 -->
        <div class="row g-3 mb-4" id="bagian-fisik-bansos">
            <div class="col-lg-6">
                <div class="widget-card h-100">
                    <div class="widget-header">
                        <h6 class="fw-bold mb-0">Monitoring Tahapan Milestone Fisik (Fitur #15)</h6>
                    </div>
                    <div class="widget-body table-responsive">
                        <table class="table table-pantas table-bordered mb-0 searchable-table">
                            <thead>
                                <tr>
                                    <th>Proyek</th>
                                    <th>Tahapan Fisik</th>
                                    <th>Bobot</th>
                                    <th>Target</th>
                                    <th>Status / Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($daftar_milestone as $ms)
                                <tr>
                                    <td class="fw-bold">{{ $ms->id_proyek }}</td>
                                    <td>{{ $ms->nama_tahapan_ms }}</td>
                                    <td>{{ $ms->bobot_persen_ms }}%</td>
                                    <td>{{ $ms->tgl_target_ms }}</td>
                                    <td>
                                        @if($ms->status_ms == 'Selesai')
                                            <span class="badge {{ $ms->tgl_selesai_ms > $ms->tgl_target_ms ? 'badge-peringatan' : 'badge-aman' }}">
                                                Selesai ({{ $ms->tgl_selesai_ms }})
                                            </span>
                                        @else
                                            <form action="{{ route('pantas.milestone.selesai', $ms->id_ms) }}" method="POST" class="d-inline">
                                                @csrf
                                                <button type="submit" class="btn btn-pantas btn-sm py-0 px-2" style="font-size: 0.72rem;">
                                                    Tandai Selesai
                                                </button>
                                            </form>
                                        @endif
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="widget-card mb-3">
                    <div class="widget-header">
                        <h6 class="fw-bold mb-0">Laporan Distribusi Bansos Keluarga (Fitur #10)</h6>
                    </div>
                    <div class="widget-body table-responsive">
                        <table class="table table-pantas table-bordered mb-0 searchable-table">
                            <thead>
                                <tr>
                                    <th>Tanggal</th>
                                    <th>Penerima</th>
                                    <th>Jenis & Detail</th>
                                    <th>Nilai</th>
                                    <th>Petugas</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($distribusi_bansos as $db)
                                <tr>
                                    <td>{{ $db->tgl_salur_bansos }}</td>
                                    <td>
                                        <div class="fw-bold">{{ $db->nama_penerima }}</div>
                                        <small class="text-muted" style="font-size: 0.72rem;">{{ $db->rt }}/{{ $db->rw }}</small>
                                    </td>
                                    <td>
                                        <span class="badge badge-netral">{{ $db->jenis_bansos }}</span>
                                        <div class="small text-muted">{{ $db->detail_bantuan_bansos }}</div>
                                    </td>
                                    <td class="fw-bold">Rp {{ number_format($db->nominal_bansos_rp, 0, ',', '.') }}</td>
                                    <td>{{ $db->petugas_penyalur }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="widget-card">
                    <div class="widget-header">
                        <h6 class="fw-bold mb-0">Arsip Penyelesaian & Serah Terima Rumah (Fitur #17)</h6>
                    </div>
                    <div class="widget-body table-responsive">
                        <table class="table table-pantas table-bordered mb-0 searchable-table">
                            <thead>
                                <tr>
                                    <th>Proyek</th>
                                    <th>Kepala Keluarga</th>
                                    <th>Tgl Serah Terima</th>
                                    <th>Biaya Terserap</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($serah_terima as $st)
                                <tr>
                                    <td class="fw-bold">{{ $st->nama_proyek_bedah_rumah }}</td>
                                    <td>{{ $st->kepala_keluarga }} ({{ $st->rt }}/{{ $st->rw }})</td>
                                    <td><span class="badge badge-aman">{{ $st->tgl_selesai_aktual }}</span></td>
                                    <td class="fw-bold">Rp {{ number_format($st->total_biaya_terserap, 0, ',', '.') }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- ROW 4: 4 FORM INPUT CRUD WICAK -->
        <div class="row g-3" id="bagian-input">
            <!-- Form 1: Tambah Proyek Bedah Rumah -->
            <div class="col-lg-6">
                <div class="widget-card accent-top h-100">
                    <div class="widget-header">
                        <h6 class="fw-bold mb-0"><i class="bi bi-house-add me-2" style="color: var(--pantas-caramel);"></i>Tambah Proyek Bedah Rumah Baru</h6>
                    </div>
                    <div class="widget-body">
                        <form action="{{ route('pantas.proyek.store') }}" method="POST">
                            @csrf
                            <div class="row g-2 mb-2">
                                <div class="col-md-4">
                                    <label class="form-label small fw-semibold mb-1">ID Proyek</label>
                                    <input type="text" name="id_proyek" class="form-control form-control-sm" placeholder="PRY-004" required>
                                </div>
                                <div class="col-md-8">
                                    <label class="form-label small fw-semibold mb-1">Warga Hasil Survei Layak Bedah Rumah</label>
                                    <select name="id_survei" class="form-select form-select-sm" required>
                                        @foreach($daftar_survei_layak as $s)
                                            <option value="{{ $s->id_survei }}">{{ $s->id_survei }} - {{ $s->nama_lengkap }} ({{ $s->rt }}/{{ $s->rw }})</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="row g-2 mb-2">
                                <div class="col-md-7">
                                    <label class="form-label small fw-semibold mb-1">Nama Proyek Bedah Rumah</label>
                                    <input type="text" name="nama_proyek_bedah_rumah" class="form-control form-control-sm" placeholder="Bedah Rumah Keluarga..." required>
                                </div>
                                <div class="col-md-5">
                                    <label class="form-label small fw-semibold mb-1">Ketua Tukang</label>
                                    <select name="id_tukang" class="form-select form-select-sm" required>
                                        @foreach($daftar_tukang as $t)
                                            <option value="{{ $t->id_tukang }}">{{ $t->nama_ketua_tukang }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="row g-2 mb-3">
                                <div class="col-md-4">
                                    <label class="form-label small fw-semibold mb-1">Tgl Mulai</label>
                                    <input type="date" name="tgl_mulai_proyek" class="form-control form-control-sm" required>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label small fw-semibold mb-1">Target Selesai</label>
                                    <input type="date" name="tgl_target_selesai" class="form-control form-control-sm" required>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label small fw-semibold mb-1">Status Awal</label>
                                    <select name="status_proyek" class="form-select form-select-sm" required>
                                        <option value="Penggalangan Dana">Penggalangan Dana</option>
                                        <option value="Sedang Dikerjakan">Sedang Dikerjakan</option>
                                    </select>
                                </div>
                            </div>
                            <button type="submit" class="btn btn-pantas btn-sm w-100">Simpan Proyek Bedah Rumah</button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Form 2: Catat Donasi Warga -->
            <div class="col-lg-6">
                <div class="widget-card accent-top h-100">
                    <div class="widget-header">
                        <h6 class="fw-bold mb-0"><i class="bi bi-heart-fill me-2" style="color: var(--pantas-caramel);"></i>Catat Donasi / Patungan Warga</h6>
                    </div>
                    <div class="widget-body">
                        <form action="{{ route('pantas.donasi.store') }}" method="POST">
                            @csrf
                            <div class="row g-2 mb-2">
                                <div class="col-md-4">
                                    <label class="form-label small fw-semibold mb-1">ID Donasi</label>
                                    <input type="text" name="id_donasi" class="form-control form-control-sm" placeholder="DNS-008" required>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label small fw-semibold mb-1">Tanggal Donasi</label>
                                    <input type="date" name="tgl_donasi" class="form-control form-control-sm" required>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label small fw-semibold mb-1">Warga Donatur</label>
                                    <select name="id_warga_donatur" class="form-select form-select-sm" required>
                                        @foreach($daftar_warga as $w)
                                            <option value="{{ $w->id_warga }}">{{ $w->nama_lengkap }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="row g-2 mb-2">
                                <div class="col-md-6">
                                    <label class="form-label small fw-semibold mb-1">Proyek Tujuan</label>
                                    <select name="id_proyek" class="form-select form-select-sm">
                                        <option value="">-- Kas Bansos Umum RW --</option>
                                        @foreach($daftar_proyek as $p)
                                            <option value="{{ $p->id_proyek }}">{{ $p->id_proyek }} - {{ $p->nama_proyek_bedah_rumah }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-semibold mb-1">Jenis Donasi</label>
                                    <select name="jenis_donasi" class="form-select form-select-sm" required>
                                        <option value="Uang Tunai">Uang Tunai</option>
                                        <option value="Material Fisik">Material Fisik</option>
                                        <option value="Tenaga Kerja">Tenaga Kerja</option>
                                        <option value="Sembako">Sembako</option>
                                    </select>
                                </div>
                            </div>
                            <div class="row g-2 mb-3">
                                <div class="col-md-5">
                                    <label class="form-label small fw-semibold mb-1">Keterangan / Nama Item</label>
                                    <input type="text" name="keterangan_donasi" class="form-control form-control-sm" placeholder="Transfer BCA / Semen Portland 50kg" required>
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label small fw-semibold mb-1">Qty</label>
                                    <input type="number" name="qty_donasi" class="form-control form-control-sm" min="1" value="1" required>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label small fw-semibold mb-1">Nilai Rupiah (Rp)</label>
                                    <input type="number" name="nilai_donasi_rp" class="form-control form-control-sm" min="1000" required>
                                </div>
                            </div>
                            <button type="submit" class="btn btn-pantas btn-sm w-100">Simpan Donasi Warga</button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Form 3: Tambah Milestone Renovasi -->
            <div class="col-lg-6">
                <div class="widget-card h-100">
                    <div class="widget-header">
                        <h6 class="fw-bold mb-0"><i class="bi bi-flag-fill me-2" style="color: var(--pantas-caramel);"></i>Tambah Tahapan Milestone Fisik</h6>
                    </div>
                    <div class="widget-body">
                        <form action="{{ route('pantas.milestone.store') }}" method="POST">
                            @csrf
                            <div class="row g-2 mb-2">
                                <div class="col-md-4">
                                    <label class="form-label small fw-semibold mb-1">ID Milestone</label>
                                    <input type="text" name="id_ms" class="form-control form-control-sm" placeholder="MS-06" required>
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
                            <div class="row g-2 mb-3">
                                <div class="col-md-6">
                                    <label class="form-label small fw-semibold mb-1">Nama Tahapan Pekerjaan</label>
                                    <input type="text" name="nama_tahapan_ms" class="form-control form-control-sm" placeholder="Pengecatan & Finishing" required>
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label small fw-semibold mb-1">Bobot (%)</label>
                                    <input type="number" name="bobot_persen_ms" class="form-control form-control-sm" min="1" max="100" required>
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label small fw-semibold mb-1">Target Selesai</label>
                                    <input type="date" name="tgl_target_ms" class="form-control form-control-sm" required>
                                </div>
                            </div>
                            <button type="submit" class="btn btn-pantas btn-sm w-100">Simpan Tahapan Milestone</button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Form 4: Catat Penyaluran Bansos -->
            <div class="col-lg-6">
                <div class="widget-card h-100">
                    <div class="widget-header">
                        <h6 class="fw-bold mb-0"><i class="bi bi-box2-heart-fill me-2" style="color: var(--pantas-caramel);"></i>Catat Penyaluran Bansos Keluarga</h6>
                    </div>
                    <div class="widget-body">
                        <form action="{{ route('pantas.bansos.store') }}" method="POST">
                            @csrf
                            <div class="row g-2 mb-2">
                                <div class="col-md-4">
                                    <label class="form-label small fw-semibold mb-1">ID Bansos</label>
                                    <input type="text" name="id_bansos" class="form-control form-control-sm" placeholder="BNS-005" required>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label small fw-semibold mb-1">Tanggal Salur</label>
                                    <input type="date" name="tgl_salur_bansos" class="form-control form-control-sm" required>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label small fw-semibold mb-1">Warga Penerima</label>
                                    <select name="id_warga_penerima" class="form-select form-select-sm" required>
                                        @foreach($daftar_penerima_bansos as $pb)
                                            <option value="{{ $pb->id_warga }}">{{ $pb->nama_lengkap }} ({{ $pb->rt }}/{{ $pb->rw }})</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="row g-2 mb-3">
                                <div class="col-md-3">
                                    <label class="form-label small fw-semibold mb-1">Jenis Bansos</label>
                                    <select name="jenis_bansos" class="form-select form-select-sm" required>
                                        <option value="Sembako">Sembako</option>
                                        <option value="Santunan Tunai">Santunan Tunai</option>
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label small fw-semibold mb-1">Detail Bantuan</label>
                                    <input type="text" name="detail_bantuan_bansos" class="form-control form-control-sm" placeholder="Paket Sembako Bulanan" required>
                                </div>
                                <div class="col-md-2">
                                    <label class="form-label small fw-semibold mb-1">Nilai (Rp)</label>
                                    <input type="number" name="nominal_bansos_rp" class="form-control form-control-sm" min="1000" required>
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label small fw-semibold mb-1">Petugas</label>
                                    <input type="text" name="petugas_penyalur" class="form-control form-control-sm" placeholder="Ketua RT 01" required>
                                </div>
                            </div>
                            <button type="submit" class="btn btn-pantas btn-sm w-100">Simpan Penyaluran Bansos</button>
                        </form>
                    </div>
                </div>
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

    document.getElementById('quickSearch').addEventListener('keyup', function () {
        const keyword = this.value.toLowerCase();
        document.querySelectorAll('.searchable-table tbody tr').forEach(row => {
            row.style.display = row.textContent.toLowerCase().includes(keyword) ? '' : 'none';
        });
    });

    const proyekLabels = @json($progres_patungan->pluck('id_proyek'));
    const targetRab    = @json($progres_patungan->pluck('target_rab_total'));
    const danaMasuk    = @json($progres_patungan->pluck('total_patungan_terkumpul'));

    new Chart(document.getElementById('patunganBarChart'), {
        type: 'bar',
        data: {
            labels: proyekLabels,
            datasets: [
                { label: 'Target RAB (Rp)', data: targetRab, backgroundColor: '#EADBC8', borderRadius: 4 },
                { label: 'Patungan Terkumpul (Rp)', data: danaMasuk, backgroundColor: '#C08552', borderRadius: 4 }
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

    const fisikData = @json($progres_fisik->take(2)->values());
    fisikData.forEach((item, idx) => {
        const canvas = document.getElementById('donutFisik' + idx);
        if (!canvas) return;
        const persen = Math.min(100, parseFloat(item.persentase_fisik) || 0);
        new Chart(canvas, {
            type: 'doughnut',
            data: {
                labels: ['Selesai', 'Sisa'],
                datasets: [{
                    data: [persen, Math.max(0, 100 - persen)],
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