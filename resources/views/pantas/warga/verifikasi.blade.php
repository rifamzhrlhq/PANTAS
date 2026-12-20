@extends('layouts.pantas')

@section('title', 'Verifikasi Donasi Warga')
@section('breadcrumb', 'Warga & Survei / Verifikasi & Riwayat Donasi')

@section('content')
@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show small" role="alert">
        <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="row g-4">
    <!-- Donasi Belum Terverifikasi -->
    <div class="col-12">
        <div class="widget-card accent-top">
            <div class="widget-header d-flex justify-content-between align-items-center">
                <h6 class="fw-bold mb-0">
                    <i class="bi bi-shield-exclamation me-2 text-warning"></i>
                    Antrean Donasi Belum Terverifikasi
                </h6>
                <span class="badge bg-warning text-dark">{{ count($belum_verifikasi) }} Menunggu</span>
            </div>
            <div class="widget-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0 small">
                        <thead class="table-light">
                            <tr>
                                <th>ID Donasi</th>
                                <th>Tanggal</th>
                                <th>Donatur</th>
                                <th>Proyek</th>
                                <th>Jenis & Keterangan</th>
                                <th class="text-end">Nilai (Rp)</th>
                                <th>Status</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($belum_verifikasi as $d)
                                <tr>
                                    <td class="fw-semibold">{{ $d->id_donasi }}</td>
                                    <td>{{ $d->tgl_donasi }}</td>
                                    <td>{{ $d->nama_donatur }}</td>
                                    <td>{{ $d->id_proyek ?? 'Kas Bansos Umum' }}</td>
                                    <td>
                                        <span class="fw-semibold">{{ $d->jenis_donasi }}</span>
                                        <div class="text-muted" style="font-size: 0.75rem;">{{ $d->keterangan_donasi }} (Qty: {{ $d->qty_donasi }})</div>
                                    </td>
                                    <td class="text-end fw-bold">Rp {{ number_format($d->nilai_donasi_rp ?? 0, 0, ',', '.') }}</td>
                                    <td><span class="badge bg-secondary">{{ $d->status_verifikasi ?? 'Pending' }}</span></td>
                                    <td class="text-center">
                                        <form action="{{ route('pantas.donasi.verifikasi', $d->id_donasi) }}" method="POST" class="d-inline">
                                            @csrf
                                            <button type="submit" class="btn btn-success btn-sm py-1 px-2" onclick="return confirm('Verifikasi donasi {{ $d->id_donasi }}?')">
                                                <i class="bi bi-check-lg me-1"></i>Verifikasi
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center text-muted py-4">
                                        <i class="bi bi-check2-all text-success me-1"></i>Semua donasi sudah terverifikasi.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Riwayat Donasi Pribadi -->
    <div class="col-12">
        <div class="widget-card">
            <div class="widget-header">
                <h6 class="fw-bold mb-0">
                    <i class="bi bi-clock-history me-2" style="color: var(--pantas-caramel, #B87333);"></i>
                    Riwayat Donasi Pribadi Warga
                </h6>
            </div>
            <div class="widget-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0 small">
                        <thead class="table-light">
                            <tr>
                                <th>ID Donasi</th>
                                <th>Tanggal</th>
                                <th>Nama Donatur</th>
                                <th>Tujuan Donasi</th>
                                <th>Jenis & Keterangan</th>
                                <th class="text-end">Nilai (Rp)</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($riwayat_donasi as $r)
                                <tr>
                                    <td>{{ $r->id_donasi }}</td>
                                    <td>{{ $r->tgl_donasi }}</td>
                                    <td>
                                        <div class="fw-semibold">{{ $r->nama_donatur }}</div>
                                        <div class="text-muted" style="font-size: 0.75rem;">RT {{ $r->rt }}/RW {{ $r->rw }}</div>
                                    </td>
                                    <td>{{ $r->tujuan_donasi }}</td>
                                    <td>
                                        {{ $r->jenis_donasi }}
                                        <div class="text-muted" style="font-size: 0.75rem;">{{ $r->keterangan_donasi }}</div>
                                    </td>
                                    <td class="text-end fw-semibold">Rp {{ number_format($r->nilai_donasi_rp ?? 0, 0, ',', '.') }}</td>
                                    <td>
                                        @if(stripos($r->status_verifikasi ?? '', 'terverifikasi') !== false)
                                            <span class="badge bg-success">{{ $r->status_verifikasi }}</span>
                                        @else
                                            <span class="badge bg-warning text-dark">{{ $r->status_verifikasi ?? 'Pending' }}</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center text-muted py-4">Belum ada riwayat donasi tercatat.</td>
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