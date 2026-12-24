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
                            <th>Jenis &amp; Keterangan</th>
                            <th class="text-end">Nilai (Rp)</th>
                            <th class="text-center" style="width: 110px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($riwayat_donasi as $r)
                            <tr>
                                <td class="fw-semibold">{{ $r->id_donasi }}</td>
                                <td>{{ $r->tgl_donasi }}</td>
                                <td>
                                    <div class="fw-semibold">{{ $r->nama_donatur }}</div>
                                    <div class="text-muted" style="font-size: 0.75rem;">{{ $r->rt }}/{{ $r->rw }}</div>
                                </td>
                                <td>{{ $r->tujuan_donasi }}</td>
                                <td>
                                    <div class="fw-semibold">{{ $r->jenis_donasi }}</div>
                                    <div class="text-muted" style="font-size: 0.75rem;">{{ $r->keterangan_donasi }}</div>
                                </td>
                                <td class="text-end fw-bold">Rp {{ number_format($r->nilai_donasi_rp ?? 0, 0, ',', '.') }}</td>
                                <td class="text-center">
                                    <div class="d-flex justify-content-center gap-1">
                                        <!-- Tombol Edit -->
                                        <button type="button" class="btn btn-outline-primary btn-sm py-1 px-2"
                                                data-bs-toggle="modal" data-bs-target="#editRiwayatModal{{ $r->id_donasi }}"
                                                title="Edit Donasi">
                                            <i class="bi bi-pencil"></i>
                                        </button>

                                        <!-- Tombol Hapus -->
                                        <form action="{{ route('pantas.donasi.batal', $r->id_donasi) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-outline-danger btn-sm py-1 px-2" title="Hapus Donasi"
                                                    onclick="return confirm('Yakin ingin menghapus riwayat donasi {{ $r->id_donasi }} dari {{ $r->nama_donatur }}?')">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </div>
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

{{-- Modal Edit Riwayat Donasi --}}
@foreach($riwayat_donasi as $r)
<div class="modal fade" id="editRiwayatModal{{ $r->id_donasi }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form action="{{ route('pantas.donasi.update', $r->id_donasi) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-header">
                    <h6 class="modal-title fw-bold">Edit Donasi: {{ $r->id_donasi }}</h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Tanggal Donasi</label>
                        <input type="date" name="tgl_donasi" class="form-control form-control-sm" value="{{ $r->tgl_donasi }}" required>
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Jenis Donasi</label>
                            <select name="jenis_donasi" class="form-select form-select-sm" required>
                                <option value="Uang Tunai" {{ ($r->jenis_donasi ?? '') === 'Uang Tunai' ? 'selected' : '' }}>Uang Tunai</option>
                                <option value="Material Fisik" {{ ($r->jenis_donasi ?? '') === 'Material Fisik' ? 'selected' : '' }}>Material Fisik</option>
                                <option value="Sembako" {{ ($r->jenis_donasi ?? '') === 'Sembako' ? 'selected' : '' }}>Sembako</option>
                                <option value="Tenaga Kerja" {{ ($r->jenis_donasi ?? '') === 'Tenaga Kerja' ? 'selected' : '' }}>Tenaga Kerja</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Qty</label>
                            <input type="number" name="qty_donasi" class="form-control form-control-sm" value="{{ $r->qty_donasi ?? 1 }}" min="1" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Keterangan Donasi</label>
                        <input type="text" name="keterangan_donasi" class="form-control form-control-sm" value="{{ $r->keterangan_donasi }}" required>
                    </div>
                    <div class="mb-1">
                        <label class="form-label small fw-semibold">Nilai Donasi (Rp)</label>
                        <input type="number" name="nilai_donasi_rp" class="form-control form-control-sm" value="{{ $r->nilai_donasi_rp ?? 0 }}" min="0" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light btn-sm" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-sm text-white fw-semibold" style="background-color: var(--coffee-dark, #3E2723);">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endforeach
@endsection