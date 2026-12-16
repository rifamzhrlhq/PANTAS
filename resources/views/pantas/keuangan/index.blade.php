@extends('layouts.pantas')

@section('title', 'Ringkasan Kas & Grafik')
@section('page_title', 'Panel Keuangan RW')
@section('page_subtitle', 'Ringkasan arus kas global, serapan dana proyek, dan pintasan temuan audit.')

@section('content')
@php
    $kas_masuk     = $rekap_global->total_kas_tunai_masuk_rp ?? 0;
    $total_belanja = $rekap_global->total_belanja_material_rp ?? 0;
    $bansos_tunai  = $rekap_global->total_santunan_bansos_tunai_rp ?? 0;
    $saldo         = $rekap_global->saldo_kas_bersih_rw_rp ?? 0;
@endphp

<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card-pantas">
            <div style="font-size: 0.82rem; color: var(--text-muted);">Kas Tunai Masuk RW</div>
            <div class="fs-4 fw-bold mt-1">
                Rp {{ number_format($kas_masuk, 0, ',', '.') }}
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card-pantas">
            <div style="font-size: 0.82rem; color: var(--text-muted);">Total Belanja Material</div>
            <div class="fs-4 fw-bold mt-1">
                Rp {{ number_format($total_belanja, 0, ',', '.') }}
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card-pantas">
            <div style="font-size: 0.82rem; color: var(--text-muted);">Santunan Bansos Tunai</div>
            <div class="fs-4 fw-bold mt-1">
                Rp {{ number_format($bansos_tunai, 0, ',', '.') }}
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card-pantas">
            <div style="font-size: 0.82rem; color: var(--text-muted);">Saldo Kas Bersih RW</div>
            <div class="fs-4 fw-bold mt-1 {{ $saldo < 0 ? 'text-danger' : 'text-success' }}">
                Rp {{ number_format($saldo, 0, ',', '.') }}
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-5">
        <div class="card-pantas h-100">
            <h6 class="fw-bold mb-3">Pintasan Pengawasan & Audit</h6>
            <div class="d-flex flex-column gap-3">
                <a href="{{ route('pantas.keuangan.audit') }}" class="text-decoration-none text-dark p-3 rounded-3 border d-flex justify-content-between align-items-center">
                    <span>1. Audit Pecah Nota Toko</span>
                    <span class="badge bg-warning text-dark">
                        {{ $audit_pecah_nota->where('indikasi_pecah_nota', '!=', 'Normal')->count() }} temuan
                    </span>
                </a>
                <a href="{{ route('pantas.keuangan.audit') }}" class="text-decoration-none text-dark p-3 rounded-3 border d-flex justify-content-between align-items-center">
                    <span>2. Harga Melebihi Pagu RAB</span>
                    <span class="badge bg-danger">
                        {{ $audit_rab->where('selisih_harga_rp', '>', 0)->count() }} item
                    </span>
                </a>
                <a href="{{ route('pantas.keuangan.kas_nota') }}" class="text-decoration-none text-dark p-3 rounded-3 border d-flex justify-content-between align-items-center">
                    <span>3. Kas Proyek & Nota Mitra</span>
                    <span class="badge bg-secondary">{{ $kas_proyek->count() }} proyek</span>
                </a>
                <a href="{{ route('pantas.keuangan.efisiensi') }}" class="text-decoration-none text-dark p-3 rounded-3 border d-flex justify-content-between align-items-center">
                    <span>4. Cakupan Wilayah Bantuan</span>
                    <span class="badge bg-secondary">{{ $pemerataan->count() }} RT/RW</span>
                </a>
            </div>
        </div>
    </div>

    <div class="col-lg-7">
        <div class="card-pantas h-100">
            <h6 class="fw-bold mb-1">Serapan Dana vs. Progres Fisik Proyek</h6>
            <p class="mb-4" style="font-size: 0.82rem; color: var(--text-muted);">
                Perbandingan persentase dana terkumpul terhadap realisasi fisik lapangan.
            </p>
            <div class="row g-3">
                @foreach($kesenjangan_dana as $item)
                <div class="col-md-6">
                    <div class="p-3 rounded-3 border bg-light bg-opacity-50">
                        <div class="fw-bold mb-2">{{ $item->id_proyek }} — {{ $item->nama_proyek_bedah_rumah }}</div>
                        <div class="d-flex justify-content-between small mb-1">
                            <span>Serapan Dana</span>
                            <span class="fw-bold">{{ $item->persen_dana_terkumpul ?? 0 }}%</span>
                        </div>
                        <div class="progress mb-3" style="height: 8px;">
                            <div class="progress-bar" style="width: {{ min($item->persen_dana_terkumpul ?? 0, 100) }}%; background-color: var(--caramel);"></div>
                        </div>
                        <div class="d-flex justify-content-between small mb-1">
                            <span>Progres Fisik</span>
                            <span class="fw-bold">{{ $item->persen_progres_fisik ?? 0 }}%</span>
                        </div>
                        <div class="progress" style="height: 8px;">
                            <div class="progress-bar bg-dark" style="width: {{ min($item->persen_progres_fisik ?? 0, 100) }}%;"></div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection