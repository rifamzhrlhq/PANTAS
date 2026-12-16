@extends('layouts.pantas')

@section('title', 'Input Proyek & Donasi')
@section('breadcrumb', 'Input Proyek, Donasi, Milestone & Bansos')

@section('content')
<div class="row g-4">
    <div class="col-lg-6">
        <div class="widget-card accent-top h-100">
            <div class="widget-header">
                <h6 class="fw-bold mb-0"><i class="bi bi-house-add me-2" style="color: var(--pantas-caramel);"></i>Tambah Proyek Bedah Rumah Baru</h6>
            </div>
            <div class="widget-body">
                <form action="{{ route('pantas.proyek.store') }}" method="POST">
                    @csrf
                    <div class="row g-2 mb-3">
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold mb-1">ID Proyek</label>
                            <input type="text" name="id_proyek" class="form-control form-control-sm" placeholder="PRY-004" required>
                        </div>
                        <div class="col-md-8">
                            <label class="form-label small fw-semibold mb-1">Warga Hasil Survei Layak Bedah Rumah</label>
                            <select name="id_survei" class="form-select form-select-sm" required>
                                @foreach($daftar_survei_layak as $s)
                                    <option value="{{ $s->id_survei }}">{{ $s->id_survei }} - {{ $s->nama_lengkap }} ({{ $s->rt }}/{{ $s->rw }})</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-md-7">
                            <label class="form-label small fw-semibold mb-1">Nama Proyek Bedah Rumah</label>
                            <input type="text" name="nama_proyek_bedah_rumah" class="form-control form-control-sm" placeholder="Bedah Rumah Keluarga..." required>
                        </div>
                        <div class="col-md-5">
                            <label class="form-label small fw-semibold mb-1">Ketua Tukang</label>
                            <select name="id_tukang" class="form-select form-select-sm" required>
                                @foreach($daftar_tukang as $t)
                                    <option value="{{ $t->id_tukang }}">{{ $t->nama_ketua_tukang }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold mb-1">Tgl Mulai</label>
                            <input type="date" name="tgl_mulai_proyek" class="form-control form-control-sm" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold mb-1">Target Selesai</label>
                            <input type="date" name="tgl_target_selesai" class="form-control form-control-sm" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold mb-1">Status Awal</label>
                            <select name="status_proyek" class="form-select form-select-sm" required>
                                <option value="Penggalangan Dana">Penggalangan Dana</option>
                                <option value="Sedang Dikerjakan">Sedang Dikerjakan</option>
                            </select>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-pantas btn-sm w-100 py-2">Simpan Proyek Bedah Rumah</button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="widget-card accent-top h-100">
            <div class="widget-header">
                <h6 class="fw-bold mb-0"><i class="bi bi-heart-fill me-2" style="color: var(--pantas-caramel);"></i>Catat Donasi / Patungan Warga</h6>
            </div>
            <div class="widget-body">
                <form action="{{ route('pantas.donasi.store') }}" method="POST">
                    @csrf
                    <div class="row g-2 mb-3">
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold mb-1">ID Donasi</label>
                            <input type="text" name="id_donasi" class="form-control form-control-sm" placeholder="DNS-008" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold mb-1">Tanggal Donasi</label>
                            <input type="date" name="tgl_donasi" class="form-control form-control-sm" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold mb-1">Warga Donatur</label>
                            <select name="id_warga_donatur" class="form-select form-select-sm" required>
                                @foreach($daftar_warga as $w)
                                    <option value="{{ $w->id_warga }}">{{ $w->nama_lengkap }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold mb-1">Proyek Tujuan</label>
                            <select name="id_proyek" class="form-select form-select-sm">
                                <option value="">-- Kas Bansos Umum RW --</option>
                                @foreach($daftar_proyek as $p)
                                    <option value="{{ $p->id_proyek }}">{{ $p->id_proyek }} - {{ $p->nama_proyek_bedah_rumah }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold mb-1">Jenis Donasi</label>
                            <select name="jenis_donasi" class="form-select form-select-sm" required>
                                <option value="Uang Tunai">Uang Tunai</option>
                                <option value="Material Fisik">Material Fisik</option>
                                <option value="Tenaga Kerja">Tenaga Kerja</option>
                                <option value="Sembako">Sembako</option>
                            </select>
                        </div>
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-md-5">
                            <label class="form-label small fw-semibold mb-1">Keterangan / Nama Item</label>
                            <input type="text" name="keterangan_donasi" class="form-control form-control-sm" placeholder="Transfer BCA / Semen 50kg" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small fw-semibold mb-1">Qty</label>
                            <input type="number" name="qty_donasi" class="form-control form-control-sm" min="1" value="1" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold mb-1">Nilai Rupiah (Rp)</label>
                            <input type="number" name="nilai_donasi_rp" class="form-control form-control-sm" min="1000" required>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-pantas btn-sm w-100 py-2">Simpan Donasi Warga</button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="widget-card h-100">
            <div class="widget-header">
                <h6 class="fw-bold mb-0"><i class="bi bi-flag-fill me-2" style="color: var(--pantas-caramel);"></i>Tambah Tahapan Milestone Fisik</h6>
            </div>
            <div class="widget-body">
                <form action="{{ route('pantas.milestone.store') }}" method="POST">
                    @csrf
                    <div class="row g-2 mb-3">
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold mb-1">ID Milestone</label>
                            <input type="text" name="id_ms" class="form-control form-control-sm" placeholder="MS-06" required>
                        </div>
                        <div class="col-md-8">
                            <label class="form-label small fw-semibold mb-1">Proyek Bedah Rumah</label>
                            <select name="id_proyek" class="form-select form-select-sm" required>
                                @foreach($daftar_proyek as $p)
                                    <option value="{{ $p->id_proyek }}">{{ $p->id_proyek }} - {{ $p->nama_proyek_bedah_rumah }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold mb-1">Nama Tahapan Pekerjaan</label>
                            <input type="text" name="nama_tahapan_ms" class="form-control form-control-sm" placeholder="Pengecatan & Finishing" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small fw-semibold mb-1">Bobot (%)</label>
                            <input type="number" name="bobot_persen_ms" class="form-control form-control-sm" min="1" max="100" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small fw-semibold mb-1">Target Selesai</label>
                            <input type="date" name="tgl_target_ms" class="form-control form-control-sm" required>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-pantas btn-sm w-100 py-2">Simpan Tahapan Milestone</button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="widget-card h-100">
            <div class="widget-header">
                <h6 class="fw-bold mb-0"><i class="bi bi-box2-heart-fill me-2" style="color: var(--pantas-caramel);"></i>Catat Penyaluran Bansos Keluarga</h6>
            </div>
            <div class="widget-body">
                <form action="{{ route('pantas.bansos.store') }}" method="POST">
                    @csrf
                    <div class="row g-2 mb-3">
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold mb-1">ID Bansos</label>
                            <input type="text" name="id_bansos" class="form-control form-control-sm" placeholder="BNS-005" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold mb-1">Tanggal Salur</label>
                            <input type="date" name="tgl_salur_bansos" class="form-control form-control-sm" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold mb-1">Warga Penerima</label>
                            <select name="id_warga_penerima" class="form-select form-select-sm" required>
                                @foreach($daftar_penerima_bansos as $pb)
                                    <option value="{{ $pb->id_warga }}">{{ $pb->nama_lengkap }} ({{ $pb->rt }}/{{ $pb->rw }})</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-md-3">
                            <label class="form-label small fw-semibold mb-1">Jenis Bansos</label>
                            <select name="jenis_bansos" class="form-select form-select-sm" required>
                                <option value="Sembako">Sembako</option>
                                <option value="Santunan Tunai">Santunan Tunai</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold mb-1">Detail Bantuan</label>
                            <input type="text" name="detail_bantuan_bansos" class="form-control form-control-sm" placeholder="Paket Sembako Bulanan" required>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label small fw-semibold mb-1">Nilai (Rp)</label>
                            <input type="number" name="nominal_bansos_rp" class="form-control form-control-sm" min="1000" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small fw-semibold mb-1">Petugas</label>
                            <input type="text" name="petugas_penyalur" class="form-control form-control-sm" placeholder="Ketua RT 01" required>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-pantas btn-sm w-100 py-2">Simpan Penyaluran Bansos</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection