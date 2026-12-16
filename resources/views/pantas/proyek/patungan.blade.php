@extends('layouts.pantas')

@section('title', 'Patungan & Komposisi Donasi')
@section('breadcrumb', 'Patungan & Komposisi Donasi')

@section('content')
<div class="row g-4">
    <div class="col-lg-4">
        <div class="widget-card accent-top h-100">
            <div class="widget-header">
                <h6 class="fw-bold mb-0">Progres Patungan per Keluarga</h6>
                <span class="badge rounded-pill" style="background-color: var(--pantas-caramel); font-size: 0.7rem;">{{ $progres_patungan->count() }} Proyek</span>
            </div>
            <div class="widget-body">
                @forelse($progres_patungan as $pp)
                <div class="py-3 border-bottom" style="border-color: #F3EAE0 !important;">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <strong>{{ $pp->nama_proyek_bedah_rumah }}</strong>
                        <span class="badge {{ $pp->status_proyek == 'Selesai Serah Terima' ? 'badge-aman' : 'badge-peringatan' }}">
                            {{ $pp->persentase_dana ?? 0 }}%
                        </span>
                    </div>
                    <small class="text-muted d-block mb-2">
                        Penerima: {{ $pp->nama_penerima }}<br>
                        Terkumpul Rp {{ number_format($pp->total_patungan_terkumpul, 0, ',', '.') }} / Rp {{ number_format($pp->target_rab_total, 0, ',', '.') }}
                    </small>
                    <div class="progress progress-pantas mb-2">
                        <div class="progress-bar" style="width: {{ min(100, $pp->persentase_dana ?? 0) }}%"></div>
                    </div>
                    <div class="d-flex justify-content-between align-items-center">
                        <small class="text-muted">Kurang: Rp {{ number_format($pp->sisa_kekurangan_dana, 0, ',', '.') }}</small>
                        @if($pp->status_proyek !== 'Selesai Serah Terima')
                            <form action="{{ route('pantas.proyek.selesai', $pp->id_proyek) }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-outline-success btn-sm py-0 px-2" style="font-size: 0.72rem;" onclick="return confirm('Tandai proyek {{ $pp->id_proyek }} Selesai Serah Terima?')">
                                    Serah Terima
                                </button>
                            </form>
                        @else
                            <span class="badge badge-aman">Selesai Serah Terima</span>
                        @endif
                    </div>
                </div>
                @empty
                <div class="text-center text-muted py-4">Belum ada data progres patungan.</div>
                @endforelse
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="widget-card h-100">
            <div class="widget-header">
                <h6 class="fw-bold mb-0">Kecepatan Penggalangan Dana</h6>
                <span class="badge badge-netral">Estimasi Harian</span>
            </div>
            <div class="widget-body">
                @forelse($kecepatan_dana as $kd)
                <div class="py-3 border-bottom" style="border-color: #F3EAE0 !important;">
                    <div class="fw-semibold mb-1">{{ $kd->nama_proyek_bedah_rumah }}</div>
                    <div class="d-flex justify-content-between align-items-center">
                        <small class="text-muted">Rata-rata: <strong>Rp {{ number_format($kd->rata_rata_dana_per_hari, 0, ',', '.') }}/hari</strong> ({{ $kd->hari_berjalan }} hr)</small>
                        @if($kd->sisa_kekurangan_dana == 0)
                            <span class="badge badge-aman">Dana Terpenuhi</span>
                        @elseif(is_null($kd->estimasi_hari_terpenuhi))
                            <span class="badge badge-bahaya">Belum Ada Dana</span>
                        @else
                            <span class="badge badge-peringatan">± {{ $kd->estimasi_hari_terpenuhi }} hari lagi</span>
                        @endif
                    </div>
                </div>
                @empty
                <div class="text-center text-muted py-4">Belum ada data kecepatan dana.</div>
                @endforelse
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="widget-card h-100">
            <div class="widget-header">
                <h6 class="fw-bold mb-0">Komposisi Sumbangan Warga</h6>
                <span class="badge badge-netral">4 Kategori</span>
            </div>
            <div class="widget-body">
                @forelse($komposisi_donasi as $km)
                <div class="py-3 border-bottom" style="border-color: #F3EAE0 !important;">
                    <div class="fw-semibold mb-2">{{ $km->nama_proyek_bedah_rumah }}</div>
                    <div class="row g-2" style="font-size: 0.78rem;">
                        <div class="col-6 text-muted">Tunai: <strong class="text-dark">Rp {{ number_format($km->total_uang_tunai, 0, ',', '.') }}</strong></div>
                        <div class="col-6 text-muted">Material: <strong class="text-dark">Rp {{ number_format($km->total_material_fisik, 0, ',', '.') }}</strong></div>
                        <div class="col-6 text-muted">Tenaga: <strong class="text-dark">Rp {{ number_format($km->total_tenaga_kerja, 0, ',', '.') }}</strong></div>
                        <div class="col-6 text-muted">Sembako: <strong class="text-dark">Rp {{ number_format($km->total_sembako, 0, ',', '.') }}</strong></div>
                    </div>
                </div>
                @empty
                <div class="text-center text-muted py-4">Belum ada data komposisi sumbangan.</div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection