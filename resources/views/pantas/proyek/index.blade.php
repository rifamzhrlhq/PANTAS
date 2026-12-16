@extends('layouts.pantas')

@section('title', 'Ringkasan Patungan & Fisik')
@section('breadcrumb', 'Ringkasan Patungan & Fisik')

@section('content')
@php
    $total_target_rab = $progres_patungan->sum('target_rab_total');
    $total_patungan   = $progres_patungan->sum('total_patungan_terkumpul');
    $total_bansos_rp  = $distribusi_bansos->sum('nominal_bansos_rp');
    $jml_proyek_molor = $progres_fisik->where('status_jadwal', 'Terlambat')->count();
@endphp

<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="widget-card accent-top p-3">
            <div class="text-muted small">Total Target RAB Bedah Rumah</div>
            <div class="fs-4 fw-bold font-heading mt-1">Rp {{ number_format($total_target_rab, 0, ',', '.') }}</div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="widget-card accent-top p-3">
            <div class="text-muted small">Patungan Warga Terkumpul</div>
            <div class="fs-4 fw-bold font-heading mt-1" style="color: var(--pantas-caramel);">Rp {{ number_format($total_patungan, 0, ',', '.') }}</div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="widget-card accent-top p-3">
            <div class="text-muted small">Total Bansos Keluarga Tersalurkan</div>
            <div class="fs-4 fw-bold font-heading mt-1">Rp {{ number_format($total_bansos_rp, 0, ',', '.') }}</div>
        </div>
    </div>
</div>

<div class="row g-4 mb-4">
    <div class="col-lg-4">
        <div class="widget-card h-100">
            <div class="widget-header">
                <h6 class="fw-bold mb-0">Pintasan Status Operasional</h6>
            </div>
            <div class="widget-body d-flex flex-column gap-2">
                <a href="{{ route('pantas.proyek.patungan') }}" class="text-decoration-none text-dark p-2 rounded border d-flex justify-content-between align-items-center">
                    <span>1. Proyek Bedah Rumah</span>
                    <span class="badge badge-netral">{{ $progres_patungan->count() }} unit</span>
                </a>
                <a href="{{ route('pantas.proyek.material_tukang') }}" class="text-decoration-none text-dark p-2 rounded border d-flex justify-content-between align-items-center">
                    <span>2. Jadwal Terlambat</span>
                    <span class="badge {{ $jml_proyek_molor > 0 ? 'badge-bahaya' : 'badge-aman' }}">{{ $jml_proyek_molor }} proyek</span>
                </a>
                <a href="{{ route('pantas.proyek.fisik_bansos') }}" class="text-decoration-none text-dark p-2 rounded border d-flex justify-content-between align-items-center">
                    <span>3. Selesai Serah Terima</span>
                    <span class="badge badge-aman">{{ $serah_terima->count() }} rumah</span>
                </a>
                <a href="{{ route('pantas.proyek.fisik_bansos') }}" class="text-decoration-none text-dark p-2 rounded border d-flex justify-content-between align-items-center">
                    <span>4. Bansos Tersalurkan</span>
                    <span class="badge badge-netral">{{ $distribusi_bansos->count() }} paket</span>
                </a>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="widget-card h-100">
            <div class="widget-header">
                <h6 class="fw-bold mb-0">Perbandingan Target RAB vs. Patungan Terkumpul</h6>
            </div>
            <div class="widget-body">
                <div style="height: 210px;">
                    <canvas id="patunganBarChart"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="widget-card">
    <div class="widget-header">
        <h6 class="fw-bold mb-0">Progres Fisik Bangunan (Bobot Milestone Selesai)</h6>
        <span class="badge badge-netral">{{ $progres_fisik->count() }} Proyek Dipantau</span>
    </div>
    <div class="widget-body">
        <div class="row text-center g-4">
            @forelse($progres_fisik as $idx => $pf)
            <div class="col-md-4">
                <div class="p-3 rounded border">
                    <div style="height: 95px; position: relative;">
                        <canvas id="donutFisik{{ $idx }}"></canvas>
                    </div>
                    <div class="fw-bold mt-2">{{ $pf->id_proyek }}</div>
                    <div class="text-muted small">Fisik {{ $pf->persentase_fisik }}% • {{ $pf->status_jadwal }}</div>
                </div>
            </div>
            @empty
            <div class="col-12 text-center text-muted py-3">Belum ada data progres fisik proyek.</div>
            @endforelse
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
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
            responsive: true, maintainAspectRatio: false,
            plugins: { legend: { position: 'top', labels: { boxWidth: 12, font: { size: 11 } } } },
            scales: {
                y: { beginAtZero: true, grid: { color: '#F3EAE0' } },
                x: { grid: { display: false } }
            }
        }
    });

    const fisikData = @json($progres_fisik->values());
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
                    backgroundColor: [idx % 2 === 0 ? '#C08552' : '#8C5A3C', '#EADBC8'],
                    borderWidth: 0
                }]
            },
            options: { responsive: true, maintainAspectRatio: false, cutout: '68%', plugins: { legend: { display: false } } }
        });
    });
</script>
@endpush