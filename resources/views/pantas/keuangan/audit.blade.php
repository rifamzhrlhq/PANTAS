@extends('layouts.pantas')

@section('title', 'Audit RAB & Pecah Nota')
@section('page_title', 'Audit RAB & Deteksi Pecah Nota')
@section('page_subtitle', 'Pengawasan kewajaran harga satuan belanja dan deteksi transaksi terpecah di toko yang sama.')

@section('content')
@php
    $jumlah_peringatan = $audit_pecah_nota->filter(function ($item) {
        return str_contains(strtolower($item->status_audit_nota ?? ''), 'indikasi')
            || ($item->jumlah_nota_hari_yang_sama ?? 0) > 1;
    })->count();
@endphp

<div class="card-pantas mb-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h6 class="fw-bold mb-0">Audit Pecah Nota Toko (Tanggal &amp; Toko Sama)</h6>
        <span class="badge rounded-pill px-3 py-2" style="background-color: {{ $jumlah_peringatan > 0 ? '#FDE68A' : '#DCFCE7' }}; color: {{ $jumlah_peringatan > 0 ? '#92400E' : '#166534' }};">
            {{ $jumlah_peringatan }} Peringatan
        </span>
    </div>

    <div class="row g-3">
        @forelse($audit_pecah_nota as $pn)
        @php
            $is_indikasi = str_contains(strtolower($pn->status_audit_nota ?? ''), 'indikasi')
                || ($pn->jumlah_nota_hari_yang_sama ?? 0) > 1;
        @endphp
        <div class="col-md-6">
            <div class="p-3 rounded-3 border h-100" style="background-color: {{ $is_indikasi ? '#FFFBEB' : '#FAF7F4' }}; border-color: {{ $is_indikasi ? '#FCD34D' : '#E7DCD1' }} !important;">
                <div class="d-flex justify-content-between align-items-start mb-1">
                    <div class="fw-bold">{{ $pn->nama_toko }} ({{ $pn->id_proyek ?? $pn->id_proyek_bedah_rumah ?? '-' }})</div>
                    <span class="small" style="color: var(--text-muted);">{{ $pn->tgl_belanja }}</span>
                </div>
                <div class="d-flex justify-content-between align-items-center mt-2">
                    <span class="small" style="color: var(--text-muted);">
                        {{ $pn->jumlah_nota_hari_yang_sama }} nota &bull; Total <strong>Rp {{ number_format($pn->total_nominal_gabungan_rp ?? 0, 0, ',', '.') }}</strong>
                    </span>
                    <span class="badge rounded-pill" style="background-color: {{ $is_indikasi ? '#FEF3C7' : '#DCFCE7' }}; color: {{ $is_indikasi ? '#92400E' : '#166534' }};">
                        {{ $is_indikasi ? 'Indikasi Pecah Nota' : 'Normal' }}
                    </span>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12 text-center text-muted py-3">Belum ada data audit transaksi toko.</div>
        @endforelse
    </div>
</div>

<!-- Bagian 2: Evaluasi Harga Riil Belanja vs Pagu RAB -->
<div class="card-pantas">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h6 class="fw-bold mb-0">Evaluasi Harga Riil Belanja vs. Pagu RAB</h6>
        <span class="badge rounded-pill px-3 py-2" style="background-color: #EFE5DC; color: var(--coffee-dark);">
            {{ $audit_rab->count() }} Item RAB
        </span>
    </div>

    <div class="table-responsive">
        <table class="table table-pantas mb-0">
            <thead>
                <tr>
                    <th>Kode RAB</th>
                    <th>Proyek</th>
                    <th>Nama Item</th>
                    <th class="text-end">Harga Pagu RAB</th>
                    <th class="text-end">Rata-rata Harga Riil</th>
                    <th class="text-end">Selisih</th>
                    <th class="text-center">Status Audit</th>
                </tr>
            </thead>
            <tbody>
                @forelse($audit_rab as $rab)
                @php
                    $pagu = $rab->harga_satuan_rab ?? 0;
                    $riil = $rab->rata_rata_harga_toko ?? 0;
                    $selisih = $riil > 0 ? ($riil - $pagu) : 0;
                    $melebihi = str_contains(strtolower($rab->status_audit_harga ?? ''), 'melebihi') || $selisih > 0;
                @endphp
                <tr>
                    <td class="fw-bold">{{ $rab->kode_rab }}</td>
                    <td>{{ $rab->nama_proyek_bedah_rumah }}</td>
                    <td>{{ $rab->nama_item_rab }}</td>
                    <td class="text-end">Rp {{ number_format($pagu, 0, ',', '.') }}</td>
                    <td class="text-end">Rp {{ number_format($riil, 0, ',', '.') }}</td>
                    <td class="text-end fw-bold {{ $selisih > 0 ? 'text-danger' : ($selisih < 0 ? 'text-success' : '') }}">
                        {{ $selisih > 0 ? '+' : '' }}Rp {{ number_format($selisih, 0, ',', '.') }}
                    </td>
                    <td class="text-center">
                        <span class="badge rounded-pill" style="background-color: {{ $melebihi ? '#FEE2E2' : '#DCFCE7' }}; color: {{ $melebihi ? '#991B1B' : '#166534' }};">
                            {{ $rab->status_audit_harga ?? 'Sesuai / Hemat' }}
                        </span>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center py-4 text-muted">Belum ada data evaluasi RAB.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection