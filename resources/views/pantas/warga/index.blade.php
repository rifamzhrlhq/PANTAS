@extends('layouts.pantas')

@section('title', 'Katalog Kelayakan Warga')
@section('breadcrumb', 'Warga & Survei / Katalog Kelayakan')

@section('content')
@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show small" role="alert">
        <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<!-- Ringkasan Klasifikasi Warga -->
<div class="row g-3 mb-4">
    @forelse($rekap_klasifikasi as $rekap)
        <div class="col-md-4">
            <div class="widget-card accent-top h-100">
                <div class="widget-body">
                    <div class="small text-muted fw-semibold mb-1">{{ $rekap->keputusan_sistem ?? 'Belum Diklasifikasi' }}</div>
                    <h4 class="fw-bold mb-1" style="color: var(--pantas-coffee-dark, #3E2723);">
                        {{ number_format($rekap->jumlah_keluarga ?? 0, 0, ',', '.') }} Keluarga
                    </h4>
                    <div class="small text-muted">
                        Total {{ number_format($rekap->total_jiwa ?? 0, 0, ',', '.') }} jiwa terdampak
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="alert alert-light border small text-muted mb-0">
                Belum ada data rekap klasifikasi warga. Silakan input data survei kelayakan terlebih dahulu.
            </div>
        </div>
    @endforelse
</div>

<!-- Tabel Katalog Kelayakan Keluarga -->
<div class="widget-card">
    <div class="widget-header d-flex justify-content-between align-items-center">
        <h6 class="fw-bold mb-0">
            <i class="bi bi-people-fill me-2" style="color: var(--pantas-caramel, #B87333);"></i>
            Katalog Kelayakan Keluarga
        </h6>
        <a href="{{ route('pantas.warga.input') }}" class="btn btn-pantas btn-sm">
            <i class="bi bi-plus-lg me-1"></i>Input Warga & Survei
        </a>
    </div>
    <div class="widget-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 small">
                <thead class="table-light">
                    <tr>
                        <th>ID / Nama Warga</th>
                        <th>NIK</th>
                        <th>RT/RW</th>
                        <th>Anggota</th>
                        <th class="text-end">Pendapatan / Bln</th>
                        <th>Luas / Struktur</th>
                        <th>Status Hunian</th>
                        <th>Ekonomi</th>
                        <th>Keputusan Sistem</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($katalog_kelayakan as $row)
                        <tr>
                            <td>
                                <div class="fw-bold">{{ $row->nama_lengkap }}</div>
                                <div class="text-muted" style="font-size: 0.75rem;">{{ $row->id_warga }} @if($row->id_survei) • {{ $row->id_survei }} @endif</div>
                            </td>
                            <td>{{ $row->nik ?? '-' }}</td>
                            <td>{{ $row->rt }}/{{ $row->rw }}</td>
                            <td>{{ $row->jumlah_anggota_keluarga ?? '-' }} jiwa</td>
                            <td class="text-end">
                                @if(!is_null($row->pendapatan_bulanan_rp))
                                    Rp {{ number_format($row->pendapatan_bulanan_rp, 0, ',', '.') }}
                                @else
                                    -
                                @endif
                            </td>
                            <td>
                                @if(!is_null($row->luas_bangunan_m2))
                                    {{ $row->luas_bangunan_m2 }} m² • {{ $row->kondisi_struktur }}
                                @else
                                    <span class="text-muted">Belum disurvei</span>
                                @endif
                            </td>
                            <td>{{ $row->status_kelayakan_hunian ?? '-' }}</td>
                            <td>{{ $row->status_kemampuan_ekonomi ?? '-' }}</td>
                            <td>
                                @php $kep = $row->keputusan_sistem ?? 'BELUM DISURVEI'; @endphp
                                @if($kep === 'BEDAH RUMAH & BANSOS')
                                    <span class="badge bg-danger">{{ $kep }}</span>
                                @elseif($kep === 'BANSOS REGULER SAJA')
                                    <span class="badge bg-warning text-dark">{{ $kep }}</span>
                                @elseif($kep === 'BELUM DISURVEI')
                                    <span class="badge bg-secondary">{{ $kep }}</span>
                                @else
                                    <span class="badge bg-success">{{ $kep }}</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center text-muted py-4">Belum ada data warga terdaftar.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection