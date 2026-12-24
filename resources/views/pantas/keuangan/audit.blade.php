@extends('layouts.pantas')

@section('title', 'Audit RAB & Pecah Nota')
@section('page_title', 'Audit RAB & Deteksi Pecah Nota')
@section('page_subtitle', 'Pengawasan kewajaran harga satuan belanja dan deteksi transaksi terpecah di toko yang sama.')

@section('content')
@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show small" role="alert">
        <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@if($errors->any())
    <div class="alert alert-danger alert-dismissible fade show small" role="alert">
        <ul class="mb-0 ps-3">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@php
    $jumlah_peringatan = $audit_pecah_nota->filter(function ($item) {
        return str_contains(strtolower($item->status_audit_nota ?? ''), 'indikasi')
            || ($item->jumlah_nota_hari_yang_sama ?? 0) > 1;
    })->count();

    // Kelompokkan item RAB berdasarkan proyek agar 1 proyek = 1 blok rapi
    $audit_rab_per_proyek = $audit_rab->groupBy('nama_proyek_bedah_rumah');
@endphp

<!-- 1. Audit Pecah Nota -->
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

<!-- 2. Evaluasi Harga Riil Belanja vs. RAB (Dikelompokkan per Proyek + Tombol Edit & Hapus) -->
<div class="card-pantas">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h6 class="fw-bold mb-0">Evaluasi Harga Riil Belanja vs. RAB (Per Proyek)</h6>
            <small style="color: var(--text-muted);">Setiap proyek dikelompokkan terpisah beserta subtotal harga RAB, selisih, serta tombol edit &amp; hapus item.</small>
        </div>
        <span class="badge rounded-pill px-3 py-2" style="background-color: #EFE5DC; color: var(--coffee-dark);">
            {{ $audit_rab_per_proyek->count() }} Proyek &bull; {{ $audit_rab->count() }} Item RAB
        </span>
    </div>

    @forelse($audit_rab_per_proyek as $nama_proyek => $items)
        @php
            $total_pagu    = $items->sum(fn($r) => $r->harga_satuan_rab ?? 0);
            $total_riil    = $items->sum(fn($r) => $r->rata_rata_harga_toko ?? 0);
            $total_selisih = $items->sum(function ($r) {
                $riil = $r->rata_rata_harga_toko ?? 0;
                $pagu = $r->harga_satuan_rab ?? 0;
                return $riil > 0 ? ($riil - $pagu) : 0;
            });
        @endphp

        <div class="border rounded-3 mb-4 overflow-hidden" style="border-color: #E7DCD1 !important;">
            <!-- Header Nama Proyek -->
            <div class="px-3 py-2 d-flex justify-content-between align-items-center" style="background-color: #FAF7F4; border-bottom: 1px solid #E7DCD1;">
                <div class="fw-bold" style="color: var(--coffee-dark);">
                    <i class="bi bi-house-door-fill me-2" style="color: var(--caramel);"></i>{{ $nama_proyek }}
                </div>
                <span class="badge rounded-pill" style="background-color: #EFE5DC; color: var(--coffee-dark);">
                    {{ $items->count() }} Item
                </span>
            </div>

            <div class="table-responsive">
                <table class="table table-pantas align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Nama Item</th>
                            <th class="text-end">Harga RAB</th>
                            <th class="text-end">Rata-rata Harga Riil</th>
                            <th class="text-end">Selisih</th>
                            <th class="text-center">Status Audit</th>
                            <th class="text-center" style="width: 110px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($items as $rab)
                        @php
                            $pagu     = $rab->harga_satuan_rab ?? 0;
                            $riil     = $rab->rata_rata_harga_toko ?? 0;
                            $selisih  = $riil > 0 ? ($riil - $pagu) : 0;
                            $melebihi = str_contains(strtolower($rab->status_audit_harga ?? ''), 'melebihi') || $selisih > 0;
                        @endphp
                        <tr>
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
                            <td class="text-center">
                                <!-- Tombol Edit -->
                                <button type="button" class="btn btn-outline-primary btn-sm py-1 px-2"
                                        data-bs-toggle="modal" data-bs-target="#editRabModal{{ $rab->kode_rab }}"
                                        title="Edit Item RAB">
                                    <i class="bi bi-pencil"></i>
                                </button>

                                <form action="{{ url('/keuangan/rab/' . $rab->kode_rab) }}" method="POST" class="d-inline"
                                      onsubmit="return confirm('Yakin ingin menghapus item RAB {{ $rab->kode_rab }} ({{ $rab->nama_item_rab }})?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger btn-sm py-1 px-2" title="Hapus Item RAB">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>

                        <div class="modal fade" id="editRabModal{{ $rab->kode_rab }}" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content">
                                    <form action="{{ url('/keuangan/rab/' . $rab->kode_rab) }}" method="POST">
                                        @csrf
                                        @method('PUT')
                                        <div class="modal-header">
                                            <h6 class="modal-title fw-bold">Edit Item RAB: {{ $rab->kode_rab }}</h6>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            <div class="mb-3">
                                                <label class="form-label small fw-semibold">Nama Item Material / Jasa</label>
                                                <input type="text" name="nama_item_rab" class="form-control form-control-sm" value="{{ $rab->nama_item_rab }}" required>
                                            </div>
                                            <div class="row g-2 mb-3">
                                                <div class="col-md-6">
                                                    <label class="form-label small fw-semibold">Kategori</label>
                                                    <input type="text" name="kategori_rab" class="form-control form-control-sm" value="{{ $rab->kategori_rab ?? '' }}" placeholder="Isi kategori..." required>
                                                </div>
                                                <div class="col-md-6">
                                                    <label class="form-label small fw-semibold">Satuan</label>
                                                    <input type="text" name="satuan_rab" class="form-control form-control-sm" value="{{ $rab->satuan_rab ?? '' }}" placeholder="Sak / Pcs..." required>
                                                </div>
                                            </div>
                                            <div class="row g-2">
                                                <div class="col-md-5">
                                                    <label class="form-label small fw-semibold">Qty</label>
                                                    <input type="number" name="qty_rab" class="form-control form-control-sm" value="{{ $rab->qty_rab ?? 1 }}" min="1" required>
                                                </div>
                                                <div class="col-md-7">
                                                    <label class="form-label small fw-semibold">Harga Satuan RAB (Rp)</label>
                                                    <input type="number" name="harga_satuan_rab" class="form-control form-control-sm" value="{{ $rab->harga_satuan_rab ?? 0 }}" min="0" required>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-light btn-sm" data-bs-dismiss="modal">Batal</button>
                                            <button type="submit" class="btn btn-sm text-white fw-semibold" style="background-color: var(--coffee-dark);">Simpan Perubahan</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr style="background-color: #FAF7F4; border-top: 2px solid #E7DCD1;">
                            <td colspan="2" class="fw-bold text-end">Total Proyek:</td>
                            <td class="text-end fw-bold">Rp {{ number_format($total_pagu, 0, ',', '.') }}</td>
                            <td class="text-end fw-bold">Rp {{ number_format($total_riil, 0, ',', '.') }}</td>
                            <td class="text-end fw-bold {{ $total_selisih > 0 ? 'text-danger' : ($total_selisih < 0 ? 'text-success' : '') }}">
                                {{ $total_selisih > 0 ? '+' : '' }}Rp {{ number_format($total_selisih, 0, ',', '.') }}
                            </td>
                            <td class="text-center">
                                <span class="small fw-semibold" style="color: var(--text-muted);">
                                    {{ $total_selisih > 0 ? 'Over Budget' : ($total_selisih < 0 ? 'Hemat' : 'Sesuai') }}
                                </span>
                            </td>
                            <td></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    @empty
        <div class="text-center py-4 text-muted">Belum ada data evaluasi RAB.</div>
    @endforelse
</div>
@endsection