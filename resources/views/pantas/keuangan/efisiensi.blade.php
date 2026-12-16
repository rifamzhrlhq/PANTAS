@extends('layouts.pantas')

@section('title', 'Efisiensi & Pemerataan')
@section('page_title', 'Efisiensi Biaya & Pemerataan Wilayah RW')
@section('page_subtitle', 'Analisis biaya konstruksi per meter persegi dan distribusi bantuan per RT/RW.')

@section('content')
<!-- Bagian 1: Indeks Efisiensi Renovasi / m2 -->
<div class="card-pantas mb-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h6 class="fw-bold mb-0">Indeks Efisiensi Renovasi / m&sup2;</h6>
        <span class="badge rounded-pill px-3 py-2" style="background-color: #EFE5DC; color: var(--coffee-dark);">
            Konstruksi Inti
        </span>
    </div>

    <div class="row g-3">
        @forelse($efisiensi_m2 as $ef)
        <div class="col-md-4">
            <div class="p-3 rounded-3 border h-100" style="background-color: #FAF7F4; border-color: #E7DCD1 !important;">
                <div class="fw-bold">{{ $ef->nama_proyek_bedah_rumah }}</div>
                <div class="small mt-1" style="color: var(--text-muted);">
                    Luas Bangunan: {{ number_format($ef->luas_bangunan_m2 ?? 0, 2, '.', ',') }} m&sup2;
                </div>
                <div class="small" style="color: var(--text-muted);">
                    Biaya Konstruksi Inti: Rp {{ number_format($ef->biaya_konstruksi_inti_rp ?? 0, 0, ',', '.') }}
                </div>
                <div class="fs-5 fw-bold mt-3" style="color: var(--coffee-dark);">
                    Rp {{ number_format($ef->biaya_renovasi_per_m2_rp ?? 0, 0, ',', '.') }} <span class="fs-6 fw-normal text-muted">/ m&sup2;</span>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12 text-center text-muted py-3">Belum ada data indeks efisiensi renovasi.</div>
        @endforelse
    </div>
</div>

<!-- Bagian 2: Pemetaan Pemerataan Bantuan Wilayah -->
<div class="card-pantas">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h6 class="fw-bold mb-0">Pemetaan Pemerataan Bantuan Wilayah</h6>
        <span class="badge rounded-pill px-3 py-2" style="background-color: #EFE5DC; color: var(--coffee-dark);">
            {{ $pemerataan->count() }} Wilayah RT/RW
        </span>
    </div>

    <div class="table-responsive">
        <table class="table table-pantas mb-0">
            <thead>
                <tr>
                    <th>RT</th>
                    <th>RW</th>
                    <th class="text-center">Jumlah KK Disurvei</th>
                    <th class="text-center">Rumah RTLH</th>
                    <th class="text-center">Proyek Bedah Rumah</th>
                    <th class="text-center">Penyaluran Bansos</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pemerataan as $pm)
                <tr>
                    <td class="fw-bold">{{ $pm->rt }}</td>
                    <td>{{ $pm->rw }}</td>
                    <td class="text-center">{{ $pm->jumlah_kk_disurvei ?? 0 }}</td>
                    <td class="text-center">{{ $pm->jumlah_rumah_rtlh ?? 0 }}</td>
                    <td class="text-center fw-bold">{{ $pm->jumlah_proyek_bedah_rumah ?? 0 }}</td>
                    <td class="text-center fw-bold">{{ $pm->jumlah_penyaluran_bansos ?? 0 }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center py-4 text-muted">Belum ada data pemerataan bantuan wilayah.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection