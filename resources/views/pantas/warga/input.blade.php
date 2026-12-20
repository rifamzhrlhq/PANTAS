@extends('layouts.pantas')

@section('title', 'Input Warga & Survei')
@section('breadcrumb', 'Warga & Survei / Input Data')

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

<div class="row g-4">
    <!-- Form Tambah Warga -->
    <div class="col-lg-5">
        <div class="widget-card accent-top h-100">
            <div class="widget-header">
                <h6 class="fw-bold mb-0">
                    <i class="bi bi-person-plus-fill me-2" style="color: var(--pantas-caramel, #B87333);"></i>
                    Tambah Data Warga
                </h6>
            </div>
            <div class="widget-body">
                <form action="{{ route('pantas.warga.store') }}" method="POST">
                    @csrf
                    <div class="row g-2 mb-3">
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold mb-1">ID Warga</label>
                            <input type="text" name="id_warga" class="form-control form-control-sm" placeholder="WRG-007" required>
                        </div>
                        <div class="col-md-8">
                            <label class="form-label small fw-semibold mb-1">Nama Lengkap</label>
                            <input type="text" name="nama_lengkap" class="form-control form-control-sm" placeholder="Bapak/Ibu ..." required>
                        </div>
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold mb-1">NIK</label>
                            <input type="text" name="nik" class="form-control form-control-sm" placeholder="3201xxxxxxxxxxxx">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold mb-1">No. HP</label>
                            <input type="text" name="no_hp" class="form-control form-control-sm" placeholder="08xxxxxxxxxx">
                        </div>
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold mb-1">RT</label>
                            <input type="text" name="rt" class="form-control form-control-sm" placeholder="01" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold mb-1">RW</label>
                            <input type="text" name="rw" class="form-control form-control-sm" placeholder="05" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold mb-1">Alamat Lengkap</label>
                        <textarea name="alamat_lengkap" class="form-control form-control-sm" rows="2" placeholder="Jl. ..."></textarea>
                    </div>
                    <button type="submit" class="btn btn-pantas btn-sm w-100 py-2">Simpan Data Warga</button>
                </form>
            </div>
        </div>
    </div>

    <!-- Form Input Survei Kelayakan -->
    <div class="col-lg-7">
        <div class="widget-card accent-top h-100">
            <div class="widget-header">
                <h6 class="fw-bold mb-0">
                    <i class="bi bi-clipboard2-check-fill me-2" style="color: var(--pantas-caramel, #B87333);"></i>
                    Input Hasil Survei Kelayakan
                </h6>
            </div>
            <div class="widget-body">
                <form action="{{ route('pantas.survei.store') }}" method="POST">
                    @csrf
                    <div class="row g-2 mb-3">
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold mb-1">ID Survei</label>
                            <input type="text" name="id_survei" class="form-control form-control-sm" placeholder="SRV-007" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold mb-1">Tanggal Survei</label>
                            <input type="date" name="tgl_survei" class="form-control form-control-sm" value="{{ date('Y-m-d') }}" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold mb-1">Warga</label>
                            <select name="id_warga" class="form-select form-select-sm" required>
                                @foreach($daftar_warga as $w)
                                    <option value="{{ $w->id_warga }}">{{ $w->id_warga }} - {{ $w->nama_lengkap }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="row g-2 mb-3">
                        <div class="col-md-3">
                            <label class="form-label small fw-semibold mb-1">Jml Keluarga</label>
                            <input type="number" name="jumlah_anggota_keluarga" class="form-control form-control-sm" min="1" value="4" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small fw-semibold mb-1">Pendapatan (Rp)</label>
                            <input type="number" name="pendapatan_bulanan_rp" class="form-control form-control-sm" min="0" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small fw-semibold mb-1">Batas Miskin RW</label>
                            <input type="number" name="batas_miskin_rw_rp" class="form-control form-control-sm" min="0" value="1500000" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small fw-semibold mb-1">Kerentanan</label>
                            <input type="text" name="kerentanan_keluarga" class="form-control form-control-sm" placeholder="Lansia / Difabel">
                        </div>
                    </div>

                    <div class="row g-2 mb-3">
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold mb-1">Luas Bangunan (m²)</label>
                            <input type="number" step="0.01" name="luas_bangunan_m2" class="form-control form-control-sm" min="1" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold mb-1">Tinggi Plafon (m)</label>
                            <input type="number" step="0.01" name="tinggi_plafon_m" class="form-control form-control-sm" min="1" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold mb-1">Kondisi Struktur</label>
                            <select name="kondisi_struktur" class="form-select form-select-sm" required>
                                <option value="Rusak Berat">Rusak Berat</option>
                                <option value="Rusak Sedang">Rusak Sedang</option>
                                <option value="Rusak Ringan">Rusak Ringan</option>
                                <option value="Layak">Layak</option>
                            </select>
                        </div>
                    </div>

                    <div class="row g-2 mb-3">
                        <div class="col-md-3">
                            <label class="form-label small fw-semibold mb-1">Aman Bencana</label>
                            <select name="lokasi_aman_bencana" class="form-select form-select-sm" required>
                                <option value="Ya">Ya</option>
                                <option value="Tidak">Tidak</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small fw-semibold mb-1">Sanitasi MCK</label>
                            <select name="akses_sanitasi_mck" class="form-select form-select-sm" required>
                                <option value="Ya">Ya</option>
                                <option value="Tidak">Tidak</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small fw-semibold mb-1">Air Bersih</label>
                            <select name="akses_air_bersih" class="form-select form-select-sm" required>
                                <option value="Ya">Ya</option>
                                <option value="Tidak">Tidak</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small fw-semibold mb-1">Cahaya/Ventilasi</label>
                            <select name="rasio_cahaya_ventilasi_layak" class="form-select form-select-sm" required>
                                <option value="Ya">Ya</option>
                                <option value="Tidak">Tidak</option>
                            </select>
                        </div>
                    </div>

                    <div class="row g-2 mb-3">
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold mb-1">Status Hunian</label>
                            <select name="status_kelayakan_hunian" class="form-select form-select-sm" required>
                                <option value="Tidak Layak Huni">Tidak Layak Huni</option>
                                <option value="Layak Huni">Layak Huni</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold mb-1">Status Ekonomi</label>
                            <select name="status_kemampuan_ekonomi" class="form-select form-select-sm" required>
                                <option value="Tidak Mampu">Tidak Mampu</option>
                                <option value="Mampu">Mampu</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold mb-1">Keputusan Sistem</label>
                            <select name="keputusan_sistem" class="form-select form-select-sm" required>
                                <option value="BEDAH RUMAH & BANSOS">BEDAH RUMAH & BANSOS</option>
                                <option value="BANSOS REGULER SAJA">BANSOS REGULER SAJA</option>
                                <option value="TIDAK LAYAK BANTUAN">TIDAK LAYAK BANTUAN</option>
                            </select>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-pantas btn-sm w-100 py-2">Simpan Hasil Survei</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection