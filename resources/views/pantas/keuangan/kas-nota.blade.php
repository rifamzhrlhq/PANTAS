@extends('layouts.pantas')

@section('title', 'Kas Proyek & Nota Mitra')
@section('page_title', 'Kas Proyek & Nota Mitra Toko')
@section('page_subtitle', 'Rincian sisa kas masing-masing proyek bedah rumah dan bukti transaksi toko.')

@section('content')
<div class="row g-4 mb-4">
    @foreach($kas_proyek as $kp)
    @php
        $donasi  = $kp->total_donasi_tunai_rp ?? $kp->total_kas_masuk_rp ?? 0;
        $belanja = $kp->total_belanja_material_rp ?? $kp->total_pengeluaran_rp ?? 0;
        $sisa    = $kp->sisa_kas_proyek_rp
            ?? $kp->saldo_kas_proyek_rp
            ?? $kp->sisa_saldo_kas_rp
            ?? $kp->sisa_kas_rp
            ?? ($donasi - $belanja);
    @endphp
    <div class="col-md-4">
        <div class="card-pantas h-100">
            <div class="d-flex justify-content-between align-items-start mb-2">
                <div class="fw-bold">{{ $kp->nama_proyek_bedah_rumah }}</div>
                <span class="badge rounded-pill" style="background-color: #EFE5DC; color: var(--coffee-dark);">
                    {{ $kp->id_proyek }}
                </span>
            </div>
            <div class="small mb-3" style="color: var(--text-muted);">
                Donasi Masuk: Rp {{ number_format($donasi, 0, ',', '.') }}
            </div>
            <div class="d-flex justify-content-between align-items-baseline pt-2 border-top" style="border-color: #F3EAE0 !important;">
                <span class="small" style="color: var(--text-muted);">Sisa Kas</span>
                <span class="fs-5 fw-bold {{ $sisa < 0 ? 'text-danger' : 'text-success' }}">
                    Rp {{ number_format($sisa, 0, ',', '.') }}
                </span>
            </div>
        </div>
    </div>
    @endforeach
</div>

<div class="card-pantas">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h6 class="fw-bold mb-0">Rincian Nota Belanja & Mitra Toko Bangunan</h6>
        <span class="badge rounded-pill px-3 py-2" style="background-color: #EFE5DC; color: var(--coffee-dark);">
            {{ $rincian_nota->count() }} Item Tercatat
        </span>
    </div>

    <div class="table-responsive">
        <table class="table table-pantas mb-0">
            <thead>
                <tr>
                    <th>No. Nota</th>
                    <th>Tanggal</th>
                    <th>Toko Mitra</th>
                    <th>Proyek</th>
                    <th>Item Material</th>
                    <th class="text-center">Qty</th>
                    <th class="text-end">Harga Riil</th>
                    <th class="text-end">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @forelse($rincian_nota as $nota)
                <tr>
                    <td class="fw-bold">{{ $nota->no_nota }}</td>
                    <td>{{ $nota->tgl_belanja }}</td>
                    <td>{{ $nota->nama_toko }}</td>
                    <td>{{ $nota->nama_proyek_bedah_rumah }}</td>
                    <td>{{ $nota->nama_item_rab }}</td>
                    <td class="text-center">{{ $nota->qty_belanja }}</td>
                    <td class="text-end">Rp {{ number_format($nota->harga_satuan_riil, 0, ',', '.') }}</td>
                    <td class="text-end fw-bold">Rp {{ number_format($nota->subtotal_belanja_rp, 0, ',', '.') }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="text-center py-4 text-muted">Belum ada transaksi nota belanja tercatat.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection