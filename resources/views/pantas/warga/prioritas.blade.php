@extends('layouts.pantas')

@section('title', 'Prioritas Bedah Rumah & Bansos')
@section('breadcrumb', 'Warga & Survei / Prioritas Bantuan')

@section('content')
<div class="row g-4">
    <!-- Prioritas Bedah Rumah -->
    <div class="col-12">
        <div class="widget-card accent-top">
            <div class="widget-header">
                <h6 class="fw-bold mb-0">
                    <i class="bi bi-house-exclamation-fill me-2" style="color: var(--pantas-caramel, #B87333);"></i>
                    Daftar Prioritas Bedah Rumah
                </h6>
                <span class="small text-muted">Diurutkan dari pendapatan terendah & survei paling awal</span>
            </div>
            <div class="widget-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0 small">
                        <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th>ID Survei</th>
                                <th>Kepala Keluarga</th>
                                <th>Alamat & RT/RW</th>
                                <th class="text-end">Pendapatan / Bln</th>
                                <th>Luas & Struktur</th>
                                <th>Kerentanan</th>
                                <th>Tgl Survei</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($prioritas_bedah_rumah as $i => $item)
                                <tr>
                                    <td class="fw-bold">{{ $i + 1 }}</td>
                                    <td><span class="badge bg-light text-dark border">{{ $item->id_survei }}</span></td>
                                    <td>
                                        <div class="fw-bold">{{ $item->nama_lengkap }}</div>
                                        <div class="text-muted" style="font-size: 0.75rem;">{{ $item->id_warga }}</div>
                                    </td>
                                    <td>
                                        {{ $item->alamat_lengkap ?? '-' }}
                                        <div class="text-muted" style="font-size: 0.75rem;">RT {{ $item->rt }} / RW {{ $item->rw }}</div>
                                    </td>
                                    <td class="text-end fw-semibold text-danger">
                                        Rp {{ number_format($item->pendapatan_bulanan_rp ?? 0, 0, ',', '.') }}
                                    </td>
                                    <td>{{ $item->luas_bangunan_m2 }} m² • {{ $item->kondisi_struktur }}</td>
                                    <td>{{ $item->kerentanan_keluarga ?? '-' }}</td>
                                    <td>{{ $item->tgl_survei }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center text-muted py-4">Tidak ada warga dalam antrean prioritas bedah rumah.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Penerima Bansos Reguler -->
    <div class="col-12">
        <div class="widget-card">
            <div class="widget-header">
                <h6 class="fw-bold mb-0">
                    <i class="bi bi-box2-heart-fill me-2" style="color: var(--pantas-caramel, #B87333);"></i>
                    Daftar Penerima Bansos Reguler
                </h6>
            </div>
            <div class="widget-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0 small">
                        <thead class="table-light">
                            <tr>
                                <th>ID Warga</th>
                                <th>Nama Lengkap</th>
                                <th>Alamat & RT/RW</th>
                                <th>Tanggungan</th>
                                <th class="text-end">Pendapatan / Bln</th>
                                <th>Status Ekonomi</th>
                                <th>Keputusan Sistem</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($penerima_bansos as $pb)
                                <tr>
                                    <td>{{ $pb->id_warga }}</td>
                                    <td class="fw-semibold">{{ $pb->nama_lengkap }}</td>
                                    <td>{{ $pb->alamat_lengkap ?? '-' }} (RT {{ $pb->rt }}/RW {{ $pb->rw }})</td>
                                    <td>{{ $pb->jumlah_anggota_keluarga }} jiwa</td>
                                    <td class="text-end">Rp {{ number_format($pb->pendapatan_bulanan_rp ?? 0, 0, ',', '.') }}</td>
                                    <td>{{ $pb->status_kemampuan_ekonomi }}</td>
                                    <td>
                                        <span class="badge {{ $pb->keputusan_sistem === 'BEDAH RUMAH & BANSOS' ? 'bg-danger' : 'bg-warning text-dark' }}">
                                            {{ $pb->keputusan_sistem }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center text-muted py-4">Belum ada warga penerima bansos reguler.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection